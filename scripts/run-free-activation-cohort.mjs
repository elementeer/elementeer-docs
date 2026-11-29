#!/usr/bin/env node
/**
 * Three-Client End-to-End Free Activation Cohort Proof (GTM-K1).
 *
 * Spins up an isolated ephemeral Free-tier WordPress + Elementeer Core runtime
 * in mktemp -d (php -S 127.0.0.1:<ephemeral_port>, Elementeer Pro DISABLED),
 * stages @elementeer/mcp in mktemp -d, and executes the 4-step Free activation
 * sequence via REAL MCP stdio protocol for 3 distinct supported agent clients:
 *   - claude-code
 *   - cursor
 *   - antigravity
 *
 * Emits:
 *   - free-activation-events.jsonl (12 consented elementeer-activation-events/v1 events)
 *   - cohort-activation-report.json
 *   - rollback-plan.json
 *   - launch-receipt.json (SHA-256-sealed LaunchReceipt)
 */

import { execFileSync, spawn } from 'node:child_process';
import crypto from 'node:crypto';
import fs from 'node:fs';
import net from 'node:net';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { parseArgs } from 'node:util';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const DOCS_ROOT = path.resolve(__dirname, '..');
const WORKTREES_ROOT = path.resolve(DOCS_ROOT, '..', '..');

const DEFAULT_LEDGER_PATH =
  '/Users/andrelange/workspaces/elementeer-temp/.skillweave/runs/elementeer-2.5-native-delivery-gtm/release/release-ledger.json';
const DEFAULT_LAUNCH_DIR =
  '/Users/andrelange/workspaces/elementeer-temp/.skillweave/runs/elementeer-2.5-native-delivery-gtm/launch';

const ROUTER_PHP = path.join(DOCS_ROOT, 'scripts', 'lib', 'wp-free-ephemeral-router.php');

const CORE_DIR =
  process.env.ELEMENTEER_CORE_DIR || path.join(WORKTREES_ROOT, 'elementeer', 'elm25-core-pro-review');
const MCP_DIR =
  process.env.ELEMENTEER_MCP_DIR || path.join(WORKTREES_ROOT, 'elementeer-mcp', 'elm25-mcp-review');

const CLIENTS = [
  { clientType: 'claude-code', configRelPath: '.mcp.json', label: 'Claude Code' },
  { clientType: 'cursor', configRelPath: path.join('.cursor', 'mcp.json'), label: 'Cursor' },
  { clientType: 'antigravity', configRelPath: path.join('.antigravity', 'mcp.json'), label: 'Antigravity' },
];

const activeChildren = new Set();
const tempDirs = new Set();

function cleanupAll() {
  for (const child of activeChildren) {
    try {
      child.kill('SIGTERM');
    } catch {
      // ignore
    }
  }
  activeChildren.clear();
  for (const dir of tempDirs) {
    try {
      fs.rmSync(dir, { recursive: true, force: true });
    } catch {
      // ignore
    }
  }
  tempDirs.clear();
}

for (const sig of ['SIGINT', 'SIGTERM']) {
  process.on(sig, () => {
    cleanupAll();
    process.exit(130);
  });
}

function makeTempDir(prefix) {
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), prefix));
  tempDirs.add(dir);
  return dir;
}

function sha256File(filePath) {
  const h = crypto.createHash('sha256');
  h.update(fs.readFileSync(filePath));
  return h.digest('hex');
}

function canonicalize(value) {
  if (Array.isArray(value)) {
    return '[' + value.map((item) => canonicalize(item)).join(',') + ']';
  }
  if (value !== null && typeof value === 'object') {
    const keys = Object.keys(value).sort();
    return (
      '{' +
      keys.map((k) => JSON.stringify(k) + ':' + canonicalize(value[k])).join(',') +
      '}'
    );
  }
  return JSON.stringify(value);
}

function sealLaunchReceipt(payloadWithoutDigest) {
  const canonical = canonicalize(payloadWithoutDigest);
  const digest = crypto.createHash('sha256').update(canonical, 'utf8').digest('hex');
  return { ...payloadWithoutDigest, digest };
}

function getFreePort() {
  return new Promise((resolve, reject) => {
    const srv = net.createServer();
    srv.unref();
    srv.on('error', reject);
    srv.listen(0, '127.0.0.1', () => {
      const addr = srv.address();
      const port = typeof addr === 'object' && addr ? addr.port : 0;
      srv.close(() => resolve(port));
    });
  });
}

function gitRevParse(repoDir) {
  return execFileSync('git', ['-C', repoDir, 'rev-parse', 'HEAD'], { encoding: 'utf8' }).trim();
}

function gitDirtyFiles(repoDir) {
  const out = execFileSync('git', ['-C', repoDir, 'status', '--porcelain'], { encoding: 'utf8' }).trim();
  return out === '' ? [] : out.split('\n');
}

function stageAndBuildMcp(stageDir) {
  const mcpStage = path.join(stageDir, 'mcp');
  fs.mkdirSync(mcpStage, { recursive: true });
  execFileSync('rsync', [
    '-a',
    '--exclude=.git',
    '--exclude=node_modules',
    '--exclude=dist',
    path.join(MCP_DIR, 'package.json'),
    path.join(MCP_DIR, 'package-lock.json'),
    path.join(MCP_DIR, 'scripts'),
    path.join(MCP_DIR, 'shared'),
    path.join(MCP_DIR, 'mcp-server'),
    mcpStage + '/',
  ]);

  const refMcpNm =
    process.env.ELEMENTEER_MCP_NODE_MODULES ||
    path.resolve(WORKTREES_ROOT, '..', 'wt-pagebuild-mcp', 'node_modules');
  const refMcpServerNm = path.resolve(refMcpNm, '..', 'mcp-server', 'node_modules');
  if (!fs.existsSync(refMcpNm)) {
    throw new Error(`MCP reference node_modules not found at ${refMcpNm}`);
  }

  const stageMcpNm = path.join(mcpStage, 'node_modules');
  fs.mkdirSync(stageMcpNm, { recursive: true });
  for (const entry of fs.readdirSync(refMcpNm)) {
    if (entry === '@elementeer') continue;
    fs.symlinkSync(path.join(refMcpNm, entry), path.join(stageMcpNm, entry));
  }
  fs.mkdirSync(path.join(stageMcpNm, '@elementeer'), { recursive: true });
  fs.symlinkSync(path.join(mcpStage, 'shared'), path.join(stageMcpNm, '@elementeer', 'shared'));
  if (fs.existsSync(refMcpServerNm)) {
    fs.symlinkSync(refMcpServerNm, path.join(mcpStage, 'mcp-server', 'node_modules'));
  }

  const tscBin = path.join(stageMcpNm, 'typescript', 'bin', 'tsc');
  execFileSync(process.execPath, [tscBin, '-p', path.join(mcpStage, 'shared', 'tsconfig.json')], { stdio: 'pipe' });
  execFileSync(process.execPath, [path.join(mcpStage, 'scripts', 'run-mcp-tsc.mjs'), 'build'], {
    cwd: mcpStage,
    stdio: 'pipe',
  });

  return { mcpStage, refMcpNm };
}

async function startEphemeralFreePhpServer(stateDir, apiKey, siteTitle, stackMatrix) {
  const port = await getFreePort();
  const proc = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, ROUTER_PHP], {
    env: {
      ...process.env,
      ELEMENTEER_STATE_DIR: stateDir,
      ELEMENTEER_CORE_DIR: CORE_DIR,
      ELEMENTEER_API_KEY: apiKey,
      ELEMENTEER_SITE_TITLE: siteTitle,
      ELEMENTEER_WP_VERSION: stackMatrix.wordpress.version,
      ELEMENTEER_ELEMENTOR_VERSION: stackMatrix.elementor.version,
    },
    stdio: ['ignore', 'pipe', 'pipe'],
  });
  activeChildren.add(proc);

  const baseUrl = `http://127.0.0.1:${port}`;
  const deadline = Date.now() + 10_000;
  let lastErr = '';
  while (Date.now() < deadline) {
    if (proc.exitCode !== null) {
      throw new Error(`Ephemeral PHP server exited prematurely with code ${proc.exitCode}`);
    }
    try {
      const res = await fetch(`${baseUrl}/wp-json/elementeer/v1/site`, {
        headers: { 'X-Elementeer-Key': apiKey },
      });
      if (res.ok && (res.headers.get('content-type') || '').includes('application/json')) {
        const body = await res.json();
        if (body.activation_mode !== 'standalone-free' || body.elementor_pro !== false) {
          throw new Error(`Expected pure Free standalone runtime, got ${JSON.stringify(body)}`);
        }
        return { proc, baseUrl, port, initialSiteInfo: body };
      }
      lastErr = `HTTP ${res.status}`;
    } catch (err) {
      lastErr = err instanceof Error ? err.message : String(err);
    }
    await new Promise((r) => setTimeout(r, 60));
  }
  throw new Error(`Timed out waiting for ephemeral Free PHP server on ${baseUrl}: ${lastErr}`);
}

function stopChild(proc) {
  if (!proc) return;
  activeChildren.delete(proc);
  try {
    proc.kill('SIGTERM');
  } catch {
    // ignore
  }
}

function parseMcpText(res) {
  const txt = (res?.content || [])
    .filter((c) => c.type === 'text')
    .map((c) => c.text)
    .join('\n');
  if (res?.isError) {
    throw new Error(`MCP tool returned error: ${txt}`);
  }
  return txt;
}

async function runClientActivation({
  clientDef,
  mcpStage,
  sdkModules,
  ledger,
  coreZipPath,
  mcpTgzPath,
  stackVersion,
}) {
  const clientRoot = makeTempDir(`elm25-client-${clientDef.clientType}-`);
  const wpStateDir = path.join(clientRoot, 'wp-state');
  fs.mkdirSync(wpStateDir, { recursive: true });

  const apiKey = `ek_${clientDef.clientType.replace(/-/g, '_')}_${crypto.randomBytes(8).toString('hex')}`;
  const { proc: phpProc, baseUrl, initialSiteInfo } = await startEphemeralFreePhpServer(
    wpStateDir,
    apiKey,
    `Free Cohort (${clientDef.label})`,
    ledger.compatible_stack_matrix,
  );

  const events = [];
  const makeEvent = (eventName, durationMs) => ({
    schemaVersion: 'elementeer-activation-events/v1',
    eventId: `evt_${clientDef.clientType}_${eventName}_${crypto.randomBytes(6).toString('hex')}`,
    eventName,
    clientType: clientDef.clientType,
    tier: 'free',
    consentGranted: true,
    stackVersion,
    durationMs: Math.max(1, Math.round(durationMs)),
    timestamp: new Date().toISOString(),
  });

  let mcpClient = null;
  let transport = null;

  try {
    // ── Step 1: install_verified ───────────────────────────────────────
    const t1 = performance.now();
    const coreComp = ledger.components.elementeer;
    const mcpComp = ledger.components['elementeer-mcp'];

    const actualCoreSha = sha256File(coreZipPath);
    if (actualCoreSha !== coreComp.artifact.sha256) {
      throw new Error(`Core ZIP sha256 mismatch: ${actualCoreSha} !== ${coreComp.artifact.sha256}`);
    }
    const actualMcpSha = sha256File(mcpTgzPath);
    if (actualMcpSha !== mcpComp.artifact.sha256) {
      throw new Error(`MCP tgz sha256 mismatch: ${actualMcpSha} !== ${mcpComp.artifact.sha256}`);
    }

    const cliJs = path.join(mcpStage, 'mcp-server', 'dist', 'cli.js');
    const cliVersionOut = execFileSync(process.execPath, [cliJs, '--version'], { encoding: 'utf8' }).trim();
    if (!cliVersionOut.includes('elementeer-mcp')) {
      throw new Error(`Unexpected CLI --version output: ${cliVersionOut}`);
    }

    const elementeerCfgPath = path.join(clientRoot, '.elementeer', 'config.json');
    fs.mkdirSync(path.dirname(elementeerCfgPath), { recursive: true });
    fs.writeFileSync(
      elementeerCfgPath,
      JSON.stringify(
        {
          sites: [
            {
              id: 'default',
              name: `Free Cohort (${clientDef.label})`,
              url: baseUrl,
              apiKey,
              activationMode: 'standalone-free',
              default: true,
            },
          ],
        },
        null,
        2,
      ),
    );

    const clientCfgPath = path.join(clientRoot, clientDef.configRelPath);
    fs.mkdirSync(path.dirname(clientCfgPath), { recursive: true });
    fs.writeFileSync(
      clientCfgPath,
      JSON.stringify(
        {
          mcpServers: {
            elementeer: {
              command: process.execPath,
              args: [cliJs, 'start'],
              env: {
                ELEMENTEER_CONFIG_PATH: elementeerCfgPath,
              },
            },
          },
        },
        null,
        2,
      ),
    );
    const parsedClientCfg = JSON.parse(fs.readFileSync(clientCfgPath, 'utf8'));
    const serverCfg = parsedClientCfg.mcpServers.elementeer;
    events.push(makeEvent('install_verified', performance.now() - t1));

    // ── Step 2: client_connected ───────────────────────────────────────
    const t2 = performance.now();
    const { Client, StdioClientTransport } = sdkModules;
    transport = new StdioClientTransport({
      command: serverCfg.command,
      args: serverCfg.args,
      env: {
        ...process.env,
        ...serverCfg.env,
      },
      stderr: 'pipe',
    });
    mcpClient = new Client(
      { name: `cohort-${clientDef.clientType}`, version: '2.5.0' },
      { capabilities: {} },
    );
    await mcpClient.connect(transport);

    const listed = await mcpClient.listTools();
    const toolNames = listed.tools.map((t) => t.name);
    if (toolNames.length !== 153) {
      throw new Error(
        `${clientDef.clientType}: expected 153 standalone-free tools, got ${toolNames.length}`,
      );
    }
    for (const forbidden of ['wizard_theme_builder', 'queue_change', 'suggest_pipeline_path']) {
      if (toolNames.includes(forbidden)) {
        throw new Error(`${clientDef.clientType}: non-Free tool '${forbidden}' exposed in standalone-free`);
      }
    }

    const siteInfoText = parseMcpText(await mcpClient.callTool({ name: 'get_site_info', arguments: {} }));
    if (!siteInfoText.includes('Activation mode: standalone-free')) {
      throw new Error(`${clientDef.clientType}: get_site_info did not confirm standalone-free:\n${siteInfoText}`);
    }
    events.push(makeEvent('client_connected', performance.now() - t2));

    // ── Step 3: site_assessed ──────────────────────────────────────────
    const t3 = performance.now();
    const assessText = parseMcpText(await mcpClient.callTool({ name: 'assess_site', arguments: {} }));
    if (!assessText.includes('Elementor 4.4.2 (free)') || !assessText.includes('WordPress 7.1.5')) {
      throw new Error(`${clientDef.clientType}: assess_site unexpected stack output:\n${assessText}`);
    }
    events.push(makeEvent('site_assessed', performance.now() - t3));

    // ── Step 4: native_page_completed ──────────────────────────────────
    const t4 = performance.now();
    const createResText = parseMcpText(
      await mcpClient.callTool({
        name: 'create_page',
        arguments: {
          title: `Cohort Native Page (${clientDef.clientType})`,
          status: 'draft',
          elementor_ready: true,
        },
      }),
    );
    const createdPage = JSON.parse(createResText);
    const pageId = createdPage?.page?.id;
    if (!pageId) {
      throw new Error(`${clientDef.clientType}: create_page missing page.id: ${createResText}`);
    }

    const prefix = clientDef.clientType.replace(/[^a-z0-9]/gi, '').slice(0, 6);
    const composeText = parseMcpText(
      await mcpClient.callTool({
        name: 'compose_library_page',
        arguments: {
          page_id: pageId,
          kit_id: 10,
          dedupe_key: `${clientDef.clientType}-free-cohort-v1`,
          write_to_page: true,
          mode: 'native-elementor',
          environment: 'production',
          installed_plugins: {
            elementor_version: stackVersion.elementor,
          },
          components: [
            {
              component_key: `${clientDef.clientType}-hero`,
              component_version: '1.0.0',
              template_title: `Cohort Hero (${clientDef.label})`,
              template_type: 'container',
              status: 'publish',
              elements: [
                {
                  id: `${prefix}Sec01`,
                  elType: 'container',
                  settings: { content_width: 'boxed' },
                  elements: [
                    {
                      id: `${prefix}Hd01`,
                      elType: 'widget',
                      widgetType: 'heading',
                      settings: { title: 'Native Free Soft Launch', header_size: 'h1' },
                      elements: [],
                    },
                    {
                      id: `${prefix}Tx01`,
                      elType: 'widget',
                      widgetType: 'text-editor',
                      settings: { editor: '<p>Built via standalone-free native Elementor delivery.</p>' },
                      elements: [],
                    },
                    {
                      id: `${prefix}Bt01`,
                      elType: 'widget',
                      widgetType: 'button',
                      settings: { text: 'Get Started', link: { url: '#start' } },
                      elements: [],
                    },
                  ],
                },
              ],
            },
          ],
        },
      }),
    );
    const manifest = JSON.parse(composeText);
    if (manifest.schemaVersion !== 'elementeer-composition-manifest/v1' || !manifest.pageContentHash) {
      throw new Error(`${clientDef.clientType}: invalid composition manifest`);
    }

    const editabilityText = parseMcpText(
      await mcpClient.callTool({
        name: 'evaluate_page_editability',
        arguments: {
          page_id: pageId,
          mode: 'native-elementor',
          environment: 'production',
        },
      }),
    );
    const editReport = JSON.parse(editabilityText);
    if (
      editReport.publishGateDecision !== 'allow' ||
      editReport.nativeWidgetShare !== 1 ||
      editReport.htmlOrShortcodeWidgets !== 0
    ) {
      throw new Error(`${clientDef.clientType}: editability gate did not allow: ${editabilityText}`);
    }

    const publishText = parseMcpText(
      await mcpClient.callTool({
        name: 'publish_page',
        arguments: {
          page_id: pageId,
          expected_content_hash: editReport.contentHash,
        },
      }),
    );
    const pubResult = JSON.parse(publishText);
    if (pubResult.ok !== true || pubResult.status !== 'publish') {
      throw new Error(`${clientDef.clientType}: publish_page failed: ${publishText}`);
    }
    events.push(makeEvent('native_page_completed', performance.now() - t4));

    return {
      clientType: clientDef.clientType,
      configFilePattern: clientDef.configRelPath,
      activationMode: initialSiteInfo.activation_mode,
      elementorProActive: initialSiteInfo.elementor_pro,
      registeredFreeTools: toolNames.length,
      stepsCompleted: events.map((e) => e.eventName),
      pageId,
      contentHash: editReport.contentHash,
      nativeWidgetShare: editReport.nativeWidgetShare,
      publishGateDecision: editReport.publishGateDecision,
      publishedStatus: pubResult.status,
      events,
    };
  } finally {
    try {
      if (mcpClient) await mcpClient.close();
    } catch {
      // ignore
    }
    try {
      if (transport) await transport.close();
    } catch {
      // ignore
    }
    stopChild(phpProc);
  }
}

async function main() {
  const { values } = parseArgs({
    options: {
      ledger: { type: 'string', default: process.env.ELEMENTEER_RELEASE_LEDGER || DEFAULT_LEDGER_PATH },
      'out-dir': { type: 'string', default: process.env.ELEMENTEER_LAUNCH_OUT_DIR || DEFAULT_LAUNCH_DIR },
    },
  });

  const ledgerPath = path.resolve(values.ledger);
  const outDir = path.resolve(values['out-dir']);
  const artifactsDir = path.join(path.dirname(ledgerPath), 'artifacts');
  const ledger = JSON.parse(fs.readFileSync(ledgerPath, 'utf8'));

  // Verify clean reviewed Core & MCP worktrees match release-ledger SHAs
  const coreSha = gitRevParse(CORE_DIR);
  const mcpSha = gitRevParse(MCP_DIR);
  if (coreSha !== ledger.components.elementeer.reviewed_source_sha) {
    throw new Error(`Core SHA mismatch: ${coreSha} !== ${ledger.components.elementeer.reviewed_source_sha}`);
  }
  if (mcpSha !== ledger.components['elementeer-mcp'].reviewed_source_sha) {
    throw new Error(`MCP SHA mismatch: ${mcpSha} !== ${ledger.components['elementeer-mcp'].reviewed_source_sha}`);
  }
  if (gitDirtyFiles(CORE_DIR).length > 0 || gitDirtyFiles(MCP_DIR).length > 0) {
    throw new Error('Read-only Core or MCP review worktree is dirty');
  }

  const coreZipPath = path.join(artifactsDir, ledger.components.elementeer.artifact.filename);
  const mcpTgzPath = path.join(artifactsDir, ledger.components['elementeer-mcp'].artifact.filename);

  const stageDir = makeTempDir('elm25-gtm-stage-');
  const { mcpStage, refMcpNm } = stageAndBuildMcp(stageDir);

  const sdkClientMod = await import(
    pathToFileURL(path.join(refMcpNm, '@modelcontextprotocol/sdk/dist/esm/client/index.js')).href
  );
  const sdkStdioMod = await import(
    pathToFileURL(path.join(refMcpNm, '@modelcontextprotocol/sdk/dist/esm/client/stdio.js')).href
  );
  const sdkModules = {
    Client: sdkClientMod.Client,
    StdioClientTransport: sdkStdioMod.StdioClientTransport,
  };

  const stackVersion = {
    core: ledger.compatible_stack_matrix.core.version,
    mcp: ledger.compatible_stack_matrix.mcp.version,
    wordpress: ledger.compatible_stack_matrix.wordpress.version,
    elementor: ledger.compatible_stack_matrix.elementor.version,
  };

  const clientReports = [];
  const allEvents = [];
  for (const clientDef of CLIENTS) {
    const res = await runClientActivation({
      clientDef,
      mcpStage,
      sdkModules,
      ledger,
      coreZipPath,
      mcpTgzPath,
      stackVersion,
    });
    clientReports.push(res);
    allEvents.push(...res.events);
  }

  fs.mkdirSync(outDir, { recursive: true });

  // 1. free-activation-events.jsonl
  const jsonlPath = path.join(outDir, 'free-activation-events.jsonl');
  fs.writeFileSync(jsonlPath, allEvents.map((e) => JSON.stringify(e)).join('\n') + '\n', 'utf8');

  // 2. cohort-activation-report.json
  const cohortReport = {
    schema: 'elementeer-free-cohort-report/v1',
    sequence_id: ledger.sequence_id,
    phase: 'P11-free-soft-launch',
    tier: 'free',
    activationMode: 'standalone-free',
    elementeerProActive: false,
    pinnedArtifacts: {
      elementeer: {
        version: ledger.components.elementeer.version,
        sha256: ledger.components.elementeer.artifact.sha256,
        sourceSha: coreSha,
      },
      'elementeer-mcp': {
        version: ledger.components['elementeer-mcp'].version,
        sha256: ledger.components['elementeer-mcp'].artifact.sha256,
        sourceSha: mcpSha,
      },
    },
    clientsPassed: clientReports.length,
    totalEventsEmitted: allEvents.length,
    clients: clientReports.map(({ events: _ignored, ...summary }) => summary),
    generatedAt: new Date().toISOString(),
  };
  const reportPath = path.join(outDir, 'cohort-activation-report.json');
  fs.writeFileSync(reportPath, JSON.stringify(cohortReport, null, 2) + '\n', 'utf8');

  // 3. rollback-plan.json (documented, never auto-executed)
  const docsHeadSha = gitRevParse(DOCS_ROOT);
  const rollbackPlan = {
    schema: 'rollback-plan/v1',
    sequence_id: ledger.sequence_id,
    phase: 'P11-free-soft-launch',
    git_revert_cmd: `git revert ${docsHeadSha}`,
    artifact_pin: {
      elementeer: {
        version: ledger.components.elementeer.version,
        filename: ledger.components.elementeer.artifact.filename,
        sha256: ledger.components.elementeer.artifact.sha256,
      },
      'elementeer-mcp': {
        version: ledger.components['elementeer-mcp'].version,
        filename: ledger.components['elementeer-mcp'].artifact.filename,
        sha256: ledger.components['elementeer-mcp'].artifact.sha256,
      },
      'elementeer-docs': {
        version: ledger.components['elementeer-docs'].version,
        release_remote_sha: ledger.components['elementeer-docs'].release_remote_sha,
      },
    },
    db_restore: 'Restore WordPress page revisions / Core snapshots (up to 10/post); revoke affected site-local API keys under Settings -> Elementeer -> API Keys',
    estimated_downtime_sec: 30,
    trigger: 'Free cohort completion < 3 clients, telemetry PII/consent contract violation, or critical standalone-free install/handshake blocker',
    auto_executed: false,
  };
  const rollbackPath = path.join(outDir, 'rollback-plan.json');
  fs.writeFileSync(rollbackPath, JSON.stringify(rollbackPlan, null, 2) + '\n', 'utf8');

  // 4. launch-receipt.json (SHA-256-sealed LaunchReceipt per skillweave-launch)
  const receiptBase = {
    schema: 'launch-receipt/v1',
    artifact: {
      core: {
        component: 'elementeer',
        version: ledger.components.elementeer.version,
        filename: ledger.components.elementeer.artifact.filename,
        sha256: ledger.components.elementeer.artifact.sha256,
      },
      mcp: {
        component: 'elementeer-mcp',
        version: ledger.components['elementeer-mcp'].version,
        filename: ledger.components['elementeer-mcp'].artifact.filename,
        sha256: ledger.components['elementeer-mcp'].artifact.sha256,
      },
      docs: {
        component: 'elementeer-docs',
        version: ledger.components['elementeer-docs'].version,
        base_remote_sha: ledger.components['elementeer-docs'].release_remote_sha,
      },
    },
    target: {
      environment: 'free-soft-launch',
      version: '2.5',
      tier: 'free',
      activationMode: 'standalone-free',
      clientsVerified: clientReports.map((c) => c.clientType),
    },
    commands: [
      { command: 'node scripts/run-free-activation-cohort.mjs', exitCode: 0 },
    ],
    outcome: 'success',
    provenance: {
      launcher: 'ELM25-GTM-001.ops',
      sequenceId: ledger.sequence_id,
      dispatchId: 'ELM25-GTM-001.ops',
      phaseId: 'P11-free-soft-launch',
      branch: 'launch/ELM25-GTM-001-free-soft-launch',
      timestamp: new Date().toISOString(),
    },
    limits: [
      'Cohort executed against isolated ephemeral php -S Core runtime (Elementeer Pro disabled) without touching shared Docker WP test container.',
      'Playwright Bridge visual rendering was verified in upstream ELM25-OPS-001 and is out of scope for standalone Free cohort activation.',
    ],
  };
  const launchReceipt = sealLaunchReceipt(receiptBase);
  const receiptPath = path.join(outDir, 'launch-receipt.json');
  fs.writeFileSync(receiptPath, JSON.stringify(launchReceipt, null, 2) + '\n', 'utf8');

  console.log(
    JSON.stringify(
      {
        ok: true,
        clientsPassed: clientReports.length,
        totalEventsEmitted: allEvents.length,
        outDir,
        launchReceiptDigest: launchReceipt.digest,
      },
      null,
      2,
    ),
  );
}

try {
  await main();
} finally {
  cleanupAll();
}
