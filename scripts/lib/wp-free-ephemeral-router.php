<?php
declare(strict_types=1);

namespace {
ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_DEPRECATED);

/**
 * Isolated, ephemeral Free-tier WordPress + Elementor + Elementeer Core REST runtime
 * for Elementeer 2.5 Free soft-launch cohort proof (GTM-K1).
 *
 * Strictly Free standalone: Elementeer Pro and Elementor Pro are DISABLED.
 * Persists all state in a per-client mktemp directory (ELEMENTEER_STATE_DIR).
 */

$stateDir  = getenv('ELEMENTEER_STATE_DIR') ?: sys_get_temp_dir();
$coreDir   = rtrim(getenv('ELEMENTEER_CORE_DIR') ?: '', '/');
$apiKey    = getenv('ELEMENTEER_API_KEY') ?: 'ek_elm25_free_cohort_key';
$siteTitle = getenv('ELEMENTEER_SITE_TITLE') ?: 'Elementeer Free Cohort Site';
$wpVersion = getenv('ELEMENTEER_WP_VERSION') ?: '7.1.5';
$elVersion = getenv('ELEMENTEER_ELEMENTOR_VERSION') ?: '4.4.2';

if ($coreDir === '' || !is_dir($coreDir)) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['code' => 'missing_core_dir', 'message' => 'ELEMENTEER_CORE_DIR is not set or missing.']);
    exit(1);
}

$coreVersion = '2.5.1';
if (is_file($coreDir . '/elementeer.php')) {
    $head = (string) file_get_contents($coreDir . '/elementeer.php', false, null, 0, 2048);
    if (preg_match("/define\(\s*'ELEMENTEER_VERSION'\s*,\s*'([^']+)'/", $head, $m)) {
        $coreVersion = $m[1];
    }
}

define('ABSPATH', $coreDir . '/');
define('ELEMENTEER_DIR', $coreDir . '/');
define('ELEMENTEER_VERSION', $coreVersion);
define('ELEMENTOR_VERSION', $elVersion);
// Intentionally do NOT define ELEMENTOR_PRO_VERSION or ELEMENTEER_PRO_VERSION (pure Free standalone proof).
define('ELEMENTEER_OPTION_KEYS', 'elementeer_api_keys');
define('ELEMENTEER_OPTION_GOVERNANCE', 'elementeer_governance');
define('ELEMENTEER_OPTION_ACTIVATION_MODE', 'elementeer_activation_mode');

spl_autoload_register(static function (string $class) use ($coreDir): void {
    if (str_starts_with($class, 'Elementeer\\MCP\\')) {
        $rel = str_replace('\\', '/', substr($class, strlen('Elementeer\\MCP\\'))) . '.php';
        $file = $coreDir . '/includes/' . $rel;
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

final class Elm25FreeWpStore {
    public static string $stateDir = '';
    public static string $siteTitle = 'Elementeer Free Cohort Site';
    public static string $wpVersion = '7.1.5';
    public static string $apiKey = '';
    public static array $state = [];
    public static array $routes = [];
    public static int $currentUserId = 1;
    public static int $cacheClearCount = 0;

    /** @var resource|null */
    private static $lockHandle = null;

    public static function boot(string $stateDir, string $siteTitle, string $wpVersion, string $apiKey): void {
        self::$stateDir  = rtrim($stateDir, '/');
        self::$siteTitle = $siteTitle;
        self::$wpVersion = $wpVersion;
        self::$apiKey    = $apiKey;

        if (!is_dir(self::$stateDir)) {
            mkdir(self::$stateDir, 0777, true);
        }

        $lockPath = self::$stateDir . '/wp-state.lock';
        self::$lockHandle = fopen($lockPath, 'c+');
        if (self::$lockHandle !== false) {
            flock(self::$lockHandle, LOCK_EX);
        }

        $statePath = self::$stateDir . '/wp-state.json';
        if (is_file($statePath)) {
            $raw = file_get_contents($statePath);
            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            if (is_array($decoded)) {
                self::$state = $decoded;
                return;
            }
        }

        $kitId = 10;
        self::$state = [
            'nextId' => 100,
            'posts' => [
                $kitId => [
                    'ID'            => $kitId,
                    'post_title'    => self::$siteTitle . ' Kit',
                    'post_type'     => 'elementor_library',
                    'post_status'   => 'publish',
                    'post_name'     => 'default-kit',
                    'post_content'  => '',
                    'post_excerpt'  => '',
                    'post_parent'   => 0,
                    'post_author'   => 1,
                    'post_date'     => gmdate('Y-m-d H:i:s'),
                    'post_modified' => gmdate('Y-m-d H:i:s'),
                ],
            ],
            'postMeta' => [
                $kitId => [
                    '_elementor_template_type' => 'kit',
                    '_elementor_edit_mode'     => 'builder',
                    '_elementor_page_settings' => [
                        'system_colors' => [
                            ['_id' => 'primary', 'title' => 'Primary', 'color' => '#2563EB'],
                            ['_id' => 'secondary', 'title' => 'Secondary', 'color' => '#0F172A'],
                        ],
                        'custom_colors' => [],
                        'system_typography' => [
                            ['_id' => 'primary', 'title' => 'Primary', 'typography_font_family' => 'Inter'],
                        ],
                        'custom_typography' => [],
                    ],
                ],
            ],
            'options' => [
                'blogname'                       => self::$siteTitle,
                'blogdescription'                => 'Isolated Free Soft-Launch Cohort Site',
                'permalink_structure'            => '/%postname%/',
                'timezone_string'                => 'UTC',
                'date_format'                    => 'Y-m-d',
                'time_format'                    => 'H:i',
                'start_of_week'                  => 1,
                'elementor_active_kit'           => $kitId,
                'elementor_css_print_method'     => 'external',
                'elementor_optimized_dom_output' => 'yes',
                'elementor_load_fa4_shim'        => 'no',
                'show_on_front'                  => 'posts',
                'page_on_front'                  => 0,
                'page_for_posts'                 => 0,
                'active_plugins'                 => [
                    'elementor/elementor.php',
                    'elementeer/elementeer.php',
                ],
                ELEMENTEER_OPTION_KEYS => [
                    [
                        'key'          => $apiKey,
                        'label'        => 'ELM25 Free Cohort Key',
                        'capabilities' => ['*'],
                        'created_at'   => gmdate('c'),
                        'last_used'    => null,
                        'is_active'    => true,
                    ],
                ],
                ELEMENTEER_OPTION_GOVERNANCE => [
                    'allowed_capabilities' => \Elementeer\MCP\Auth\Capabilities::ALL,
                    'require_approval'     => false,
                    'audit_log_enabled'    => true,
                    'max_keys'             => 10,
                ],
                ELEMENTEER_OPTION_ACTIVATION_MODE => 'standalone-free',
            ],
            'themeMods'   => [
                'custom_logo' => 1,
            ],
            'terms'       => [],
            'objectTerms' => [],
            'menus'       => [],
            'menuItems'   => [],
            'menuItemsById' => [],
            'menuLocations' => [],
        ];
        self::persist();
    }

    public static function persist(): void {
        $statePath = self::$stateDir . '/wp-state.json';
        file_put_contents($statePath, json_encode(self::$state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    public static function shutdown(): void {
        self::persist();
        if (self::$lockHandle !== null && is_resource(self::$lockHandle)) {
            flock(self::$lockHandle, LOCK_UN);
            fclose(self::$lockHandle);
            self::$lockHandle = null;
        }
    }
}

register_shutdown_function([Elm25FreeWpStore::class, 'shutdown']);

class WP_Error {
    private string $code;
    private string $message;
    private array $data;

    public function __construct(string $code = '', string $message = '', array $data = []) {
        $this->code    = $code;
        $this->message = $message;
        $this->data    = $data;
    }

    public function get_error_code(): string { return $this->code; }
    public function get_error_message(): string { return $this->message; }
    public function get_error_data(): array { return $this->data; }
}

class WP_REST_Request {
    private string $method;
    private string $route;
    private array $params = [];
    private array $jsonParams = [];
    private array $headers = [];

    public function __construct(string $method = 'GET', string $route = '', array $jsonParams = [], array $params = [], array $headers = []) {
        $this->method     = strtoupper($method);
        $this->route      = $route;
        $this->jsonParams = $jsonParams;
        $this->params     = $params;
        foreach ($headers as $k => $v) {
            $this->headers[strtolower((string) $k)] = (string) $v;
        }
    }

    public function get_method(): string { return $this->method; }
    public function get_route(): string { return $this->route; }
    public function set_param(string $key, mixed $value): void { $this->params[$key] = $value; }
    public function get_param(string $key): mixed { return $this->params[$key] ?? ($this->jsonParams[$key] ?? null); }
    public function get_params(): array { return array_merge($this->jsonParams, $this->params); }
    public function set_json_params(array $params): void { $this->jsonParams = $params; }
    public function get_json_params(): array { return $this->jsonParams; }
    public function set_header(string $key, string $value): void { $this->headers[strtolower($key)] = $value; }
    public function get_header(string $key): string { return $this->headers[strtolower($key)] ?? ''; }
}

class WP_REST_Response {
    public mixed $data;
    public int $status;

    public function __construct(mixed $data = null, int $status = 200) {
        $this->data   = $data;
        $this->status = $status;
    }

    public function get_data(): mixed { return $this->data; }
    public function get_status(): int { return $this->status; }
}

class WP_REST_Server {
    public const READABLE   = 'GET';
    public const CREATABLE  = 'POST';
    public const EDITABLE   = 'POST, PUT, PATCH';
    public const DELETABLE  = 'DELETE';
    public const ALLMETHODS = 'GET, POST, PUT, PATCH, DELETE';
}

class WP_Post {
    public int $ID = 0;
    public string $post_title = '';
    public string $post_type = 'post';
    public string $post_status = 'publish';
    public string $post_name = '';
    public string $post_content = '';
    public string $post_excerpt = '';
    public int $post_parent = 0;
    public int $post_author = 1;
    public string $post_date = '';
    public string $post_modified = '';

    public function __construct(array $data = []) {
        foreach ($data as $k => $v) {
            $this->$k = $v;
        }
    }
}

class WP_User {
    public int $ID = 1;
    public array $roles = ['administrator'];
    public function set_role(string $role): void { $this->roles = [$role]; }
}

class WP_Query {
    public array $posts = [];
    public int $found_posts = 0;
    public int $max_num_pages = 1;

    public function __construct(array $args = []) {
        $postType   = $args['post_type'] ?? 'post';
        $postStatus = $args['post_status'] ?? 'publish';
        $metaKey    = $args['meta_key'] ?? null;
        $metaValue  = $args['meta_value'] ?? null;
        $metaQuery  = $args['meta_query'] ?? [];
        $taxQuery   = $args['tax_query'] ?? [];
        $search     = isset($args['s']) ? strtolower((string) $args['s']) : '';
        $perPage    = (int) ($args['posts_per_page'] ?? 20);
        $paged      = max(1, (int) ($args['paged'] ?? 1));
        $orderby    = (string) ($args['orderby'] ?? 'ID');
        $order      = strtoupper((string) ($args['order'] ?? 'ASC'));
        $fields     = (string) ($args['fields'] ?? 'all');

        $statuses = is_array($postStatus) ? $postStatus : [$postStatus];
        $matched  = [];

        foreach (Elm25FreeWpStore::$state['posts'] as $row) {
            $post = new WP_Post($row);
            if ($postType !== 'any' && $post->post_type !== $postType) continue;
            if (!in_array('any', $statuses, true) && !in_array($post->post_status, $statuses, true)) continue;
            if ($search !== '' && !str_contains(strtolower($post->post_title), $search)) continue;

            $meta = Elm25FreeWpStore::$state['postMeta'][$post->ID] ?? [];
            if ($metaKey !== null) {
                $val = $meta[$metaKey] ?? null;
                if ($val === null || $val === '') continue;
                if ($metaValue !== null && $val !== $metaValue) continue;
            }
            if (is_array($metaQuery) && $metaQuery !== []) {
                $ok = true;
                foreach ($metaQuery as $clause) {
                    if (!is_array($clause) || !isset($clause['key'])) continue;
                    $k   = (string) $clause['key'];
                    $cmp = strtoupper((string) ($clause['compare'] ?? '='));
                    $val = $meta[$k] ?? null;
                    if ($cmp === 'EXISTS') {
                        if ($val === null || $val === '') { $ok = false; break; }
                    } elseif ($cmp === 'IN') {
                        $haystack = is_array($clause['value'] ?? null) ? $clause['value'] : [];
                        if (!in_array($val, $haystack, true)) { $ok = false; break; }
                    } elseif ($val !== ($clause['value'] ?? null)) {
                        $ok = false; break;
                    }
                }
                if (!$ok) continue;
            }
            if (is_array($taxQuery) && $taxQuery !== []) {
                $ok = true;
                foreach ($taxQuery as $clause) {
                    if (!is_array($clause) || !isset($clause['taxonomy'])) continue;
                    $tax = (string) $clause['taxonomy'];
                    $terms = Elm25FreeWpStore::$state['objectTerms'][$post->ID][$tax] ?? [];
                    $want = (string) ($clause['terms'] ?? '');
                    if ($want !== '' && !in_array($want, $terms, true)) { $ok = false; break; }
                }
                if (!$ok) continue;
            }
            $matched[] = $post;
        }

        usort($matched, static function (WP_Post $a, WP_Post $b) use ($orderby, $order): int {
            $cmp = match ($orderby) {
                'title'    => strcmp($a->post_title, $b->post_title),
                'modified' => strcmp($a->post_modified, $b->post_modified) ?: ($a->ID <=> $b->ID),
                default    => $a->ID <=> $b->ID,
            };
            return $order === 'DESC' ? -$cmp : $cmp;
        });

        $this->found_posts = count($matched);
        if ($perPage > 0) {
            $this->max_num_pages = max(1, (int) ceil($this->found_posts / $perPage));
            $offset = ($paged - 1) * $perPage;
            $sliced = array_slice($matched, $offset, $perPage);
        } else {
            $sliced = $matched;
        }

        if ($fields === 'ids') {
            $this->posts = array_map(static fn (WP_Post $p): int => $p->ID, $sliced);
        } else {
            $this->posts = $sliced;
        }
    }
}

function is_wp_error(mixed $thing): bool { return $thing instanceof WP_Error; }
function __(string $text, string $domain = 'default'): string { return $text; }
function sanitize_text_field(mixed $str): string { return trim(strip_tags((string) $str)); }
function sanitize_textarea_field(mixed $str): string { return trim(strip_tags((string) $str)); }
function sanitize_key(mixed $key): string { return preg_replace('/[^a-z0-9_\-]/', '', strtolower((string) $key)) ?? ''; }
function sanitize_title(mixed $title): string {
    $slug = strtolower(trim((string) $title));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
    return trim($slug, '-');
}
function sanitize_hex_color(string $color): ?string {
    $color = trim($color);
    return preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6}|[A-Fa-f0-9]{8})$/', $color) ? $color : null;
}
function esc_url_raw(mixed $url): string { return trim((string) $url); }
function absint(mixed $maybeint): int { return abs((int) $maybeint); }
function rest_sanitize_boolean(mixed $val): bool { return filter_var($val, FILTER_VALIDATE_BOOLEAN); }
function wp_kses_post(mixed $data): string { return (string) $data; }
function wp_strip_all_tags(mixed $text): string { return strip_tags((string) $text); }
function wp_json_encode(mixed $data, int $flags = 0): string|false { return json_encode($data, $flags | JSON_UNESCAPED_SLASHES); }
function wp_slash(mixed $value): mixed { return $value; }
function wp_generate_uuid4(): string {
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

function is_multisite(): bool { return false; }
function admin_url(string $path = ''): string { return get_site_url() . '/wp-admin/' . ltrim($path, '/'); }
function get_option(string $option, mixed $default = false): mixed { return Elm25FreeWpStore::$state['options'][$option] ?? $default; }
function update_option(string $option, mixed $value, mixed $autoload = null): bool {
    Elm25FreeWpStore::$state['options'][$option] = $value;
    Elm25FreeWpStore::persist();
    return true;
}
function get_theme_mod(string $name, mixed $default = false): mixed {
    if ($name === 'nav_menu_locations') return Elm25FreeWpStore::$state['menuLocations'] ?? $default;
    return Elm25FreeWpStore::$state['themeMods'][$name] ?? $default;
}
function set_theme_mod(string $name, mixed $value): void {
    if ($name === 'nav_menu_locations' && is_array($value)) {
        Elm25FreeWpStore::$state['menuLocations'] = $value;
    } else {
        Elm25FreeWpStore::$state['themeMods'][$name] = $value;
    }
    Elm25FreeWpStore::persist();
}

function get_post(int $id): ?WP_Post {
    $row = Elm25FreeWpStore::$state['posts'][$id] ?? null;
    if (is_array($row)) return new WP_Post($row);
    $menuItem = Elm25FreeWpStore::$state['menuItemsById'][$id] ?? null;
    if (is_array($menuItem)) {
        return new WP_Post(['ID' => $id, 'post_title' => (string) ($menuItem['title'] ?? ''), 'post_type' => 'nav_menu_item', 'post_status' => 'publish']);
    }
    return null;
}
function get_posts(array $args = []): array { $q = new WP_Query($args); return $q->posts; }
function get_post_status(int $id): string|false { return Elm25EphemeralStatus($id); }
function Elm25EphemeralStatus(int $id): string|false { return Elm25FreeWpStore::$state['posts'][$id]['post_status'] ?? false; }
function get_the_title(int $id): string { return (string) (Elm25FreeWpStore::$state['posts'][$id]['post_title'] ?? ''); }
function get_permalink(int $id): string { $host = $_SERVER['HTTP_HOST'] ?? '127.0.0.1'; return 'http://' . $host . '/?p=' . $id; }
function get_post_types(array|string $args = [], string $output = 'names'): array {
    if (is_array($args) && ($args['_builtin'] ?? null) === false) return [];
    $built = [
        'post' => (object) ['name' => 'post', 'label' => 'Posts', 'show_in_rest' => true],
        'page' => (object) ['name' => 'page', 'label' => 'Pages', 'show_in_rest' => true],
    ];
    return $output === 'objects' ? $built : array_keys($built);
}
function wp_roles(): object {
    return (object) ['roles' => ['administrator' => ['name' => 'Administrator'], 'editor' => ['name' => 'Editor']]];
}
function get_post_meta(int $postId, string $key = '', bool $single = false): mixed {
    if ($key === '') return Elm25FreeWpStore::$state['postMeta'][$postId] ?? [];
    return Elm25FreeWpStore::$state['postMeta'][$postId][$key] ?? ($single ? '' : []);
}
function update_post_meta(int $postId, string $key, mixed $value): bool {
    if (!isset(Elm25FreeWpStore::$state['postMeta'][$postId])) Elm25FreeWpStore::$state['postMeta'][$postId] = [];
    Elm25FreeWpStore::$state['postMeta'][$postId][$key] = $value;
    Elm25FreeWpStore::persist();
    return true;
}
function get_post_thumbnail_id(int $postId): int { return (int) (Elm25FreeWpStore::$state['postMeta'][$postId]['_thumbnail_id'] ?? 0); }
function set_post_thumbnail(int $postId, int $thumbId): bool { return update_post_meta($postId, '_thumbnail_id', $thumbId); }
function delete_post_thumbnail(int $postId): bool {
    unset(Elm25FreeWpStore::$state['postMeta'][$postId]['_thumbnail_id']);
    Elm25FreeWpStore::persist();
    return true;
}
function wp_insert_post(array $postarr, bool $wpError = false): int|WP_Error {
    $id    = (int) Elm25FreeWpStore::$state['nextId']++;
    $title = (string) ($postarr['post_title'] ?? '');
    $now   = gmdate('Y-m-d H:i:s');
    $slug  = (string) ($postarr['post_name'] ?? sanitize_title($title) ?: ('post-' . $id));
    Elm25FreeWpStore::$state['posts'][$id] = [
        'ID' => $id, 'post_title' => $title,
        'post_type' => (string) ($postarr['post_type'] ?? 'post'),
        'post_status' => (string) ($postarr['post_status'] ?? 'draft'),
        'post_name' => $slug, 'post_content' => (string) ($postarr['post_content'] ?? ''),
        'post_excerpt' => (string) ($postarr['post_excerpt'] ?? ''),
        'post_parent' => (int) ($postarr['post_parent'] ?? 0),
        'post_author' => 1, 'post_date' => $now, 'post_modified' => $now,
    ];
    if (!isset(Elm25FreeWpStore::$state['postMeta'][$id])) Elm25FreeWpStore::$state['postMeta'][$id] = [];
    Elm25FreeWpStore::persist();
    return $id;
}
function wp_update_post(array $postarr, bool $wpError = false): int|WP_Error {
    $id = (int) ($postarr['ID'] ?? 0);
    if (!isset(Elm25FreeWpStore::$state['posts'][$id])) return $wpError ? new WP_Error('not_found', 'Post not found') : 0;
    foreach (['post_title', 'post_status', 'post_name', 'post_content', 'post_excerpt', 'post_parent'] as $field) {
        if (isset($postarr[$field])) Elm25FreeWpStore::$state['posts'][$id][$field] = $postarr[$field];
    }
    Elm25FreeWpStore::$state['posts'][$id]['post_modified'] = gmdate('Y-m-d H:i:s');
    Elm25FreeWpStore::persist();
    return $id;
}
function wp_set_object_terms(int $objectId, array $terms, string $taxonomy): array {
    Elm25FreeWpStore::$state['objectTerms'][$objectId][$taxonomy] = array_values(array_map('strval', $terms));
    Elm25FreeWpStore::persist();
    return $terms;
}
function wp_get_object_terms(int $objectId, string $taxonomy, array $args = []): array {
    $terms = Elm25FreeWpStore::$state['objectTerms'][$objectId][$taxonomy] ?? [];
    if (in_array(($args['fields'] ?? ''), ['slugs', 'names', 'ids'], true)) return array_values($terms);
    return array_map(static fn (string $t) => (object) ['name' => $t, 'slug' => $t], $terms);
}
function get_the_date(string $format = 'c', WP_Post|int|null $post = null): string {
    $p = $post instanceof WP_Post ? $post : ($post !== null ? get_post((int) $post) : null);
    $raw = $p?->post_date ?? '';
    $ts = $raw !== '' ? strtotime($raw) : false;
    return gmdate($format === '' ? 'c' : $format, $ts !== false ? $ts : time());
}
function get_the_modified_date(string $format = 'c', WP_Post|int|null $post = null): string {
    $p = $post instanceof WP_Post ? $post : ($post !== null ? get_post((int) $post) : null);
    $raw = $p?->post_modified ?? '';
    $ts = $raw !== '' ? strtotime($raw) : false;
    return gmdate($format === '' ? 'c' : $format, $ts !== false ? $ts : time());
}
function wp_get_post_terms(int $postId, string $taxonomy, array $args = []): array { return wp_get_object_terms($postId, $taxonomy, $args); }
function wp_get_nav_menus(): array { return array_map(static fn ($m) => (object) $m, array_values(Elm25FreeWpStore::$state['menus'])); }
function wp_create_nav_menu(string $name): int|WP_Error {
    $id = (int) Elm25FreeWpStore::$state['nextId']++;
    Elm25FreeWpStore::$state['menus'][$id] = ['term_id' => $id, 'name' => $name, 'slug' => sanitize_title($name), 'count' => 0, 'description' => ''];
    Elm25FreeWpStore::persist();
    return $id;
}
function wp_get_nav_menu_object(int|string $menu): ?object {
    if (is_int($menu) && isset(Elm25FreeWpStore::$state['menus'][$menu])) return (object) Elm25FreeWpStore::$state['menus'][$menu];
    return null;
}
function wp_delete_nav_menu(int $id): bool { unset(Elm25FreeWpStore::$state['menus'][$id]); Elm25FreeWpStore::persist(); return true; }
function wp_get_nav_menu_items(int $menuId): array { return array_map(static fn ($i) => (object) $i, Elm25FreeWpStore::$state['menuItems'][$menuId] ?? []); }
function wp_update_nav_menu_item(int $menuId, int $menuItemDbId, array $args): int|WP_Error { return 0; }
function wp_setup_nav_menu_item(?object $menuItem): ?object { return $menuItem; }
function get_registered_nav_menus(): array { return ['primary' => 'Primary Menu']; }
function get_nav_menu_locations(): array { return Elm25FreeWpStore::$state['menuLocations'] ?? []; }

function get_bloginfo(string $show = ''): string {
    return match ($show) {
        'version'     => Elm25FreeWpStore::$wpVersion,
        'language'    => 'en-US',
        'description' => (string) (Elm25FreeWpStore::$state['options']['blogdescription'] ?? ''),
        default       => (string) (Elm25FreeWpStore::$state['options']['blogname'] ?? Elm25FreeWpStore::$siteTitle),
    };
}
function get_site_url(): string { return 'http://' . ($_SERVER['HTTP_HOST'] ?? '127.0.0.1'); }
function wp_count_posts(string $type = 'post'): object {
    $counts = ['publish' => 0, 'draft' => 0, 'private' => 0, 'pending' => 0, 'trash' => 0];
    foreach (Elm25FreeWpStore::$state['posts'] as $p) {
        if (($p['post_type'] ?? '') === $type) {
            $st = (string) ($p['post_status'] ?? 'draft');
            $counts[$st] = ($counts[$st] ?? 0) + 1;
        }
    }
    return (object) $counts;
}
function is_plugin_active(string $plugin): bool {
    return in_array($plugin, (array) get_option('active_plugins', []), true);
}
function get_plugins(): array {
    return [
        'elementor/elementor.php' => ['Name' => 'Elementor', 'Version' => ELEMENTOR_VERSION, 'Author' => 'Elementor.com'],
        'elementeer/elementeer.php' => ['Name' => 'Elementeer', 'Version' => ELEMENTEER_VERSION, 'Author' => 'Elementeer'],
    ];
}
function wp_get_theme(): array { return ['slug' => 'hello-elementor', 'name' => 'Hello Elementor', 'version' => '3.4.0', 'template' => 'hello-elementor']; }
function wp_timezone_string(): string { return 'UTC'; }
function flush_rewrite_rules(bool $hard = true): void {}
function get_users(array $args = []): array { return [1]; }
function wp_set_current_user(int $id): WP_User { Elm25FreeWpStore::$currentUserId = $id; return new WP_User(); }
function wp_get_current_user(): WP_User { return new WP_User(); }
function add_action(string $hook, callable $callback, int $priority = 10): void {}
function do_action(string $hook, mixed ...$args): void {}
function apply_filters(string $hook, mixed $value, mixed ...$args): mixed { return $value; }
function register_rest_route(string $namespace, string $route, array $args = [], bool $override = false): void {
    $full = '/' . trim($namespace, '/') . '/' . ltrim($route, '/');
    $endpoints = isset($args['callback']) ? [$args] : $args;
    if ($override || !isset(Elm25FreeWpStore::$routes[$full])) {
        Elm25FreeWpStore::$routes[$full] = $endpoints;
    } else {
        Elm25FreeWpStore::$routes[$full] = array_merge(Elm25FreeWpStore::$routes[$full], $endpoints);
    }
}
}

namespace Elementor {
    class FilesManager {
        public function clear_cache(): void { \Elm25FreeWpStore::$cacheClearCount++; }
    }
    class Plugin {
        public static ?self $instance = null;
        public FilesManager $files_manager;
        public function __construct() { $this->files_manager = new FilesManager(); }
    }
    Plugin::$instance = new Plugin();
}

namespace {
    Elm25FreeWpStore::boot($stateDir, $siteTitle, $wpVersion, $apiKey);

    // Register ONLY Core Free REST controllers (Pro explicitly disabled)
    \Elementeer\MCP\Api\Router::register();
    \Elementeer\MCP\Api\NativeBuilderIntrospection::register_rest_alias_routes();

    register_rest_route('elementeer/v1', '/pages/(?P<id>\d+)/status', [
        [
            'methods'             => 'PUT',
            'permission_callback' => '__return_true',
            'callback'            => static function (WP_REST_Request $request): WP_REST_Response|WP_Error {
                $auth = \Elementeer\MCP\Auth\Manager::get_instance()->authorize($request, 'content-structure:write');
                if (is_wp_error($auth)) return $auth;
                $id = (int) $request->get_param('id');
                $post = get_post($id);
                if (!$post || $post->post_type !== 'page') return new WP_Error('not_found', 'Page not found.', ['status' => 404]);
                $body = $request->get_json_params() ?: [];
                $status = sanitize_key($body['status'] ?? 'publish');
                if (!in_array($status, ['publish', 'draft', 'pending', 'private'], true)) {
                    return new WP_Error('invalid_status', 'Invalid page status.', ['status' => 400]);
                }
                wp_update_post(['ID' => $id, 'post_status' => $status]);
                return new WP_REST_Response(['id' => $id, 'status' => $status, 'updated' => true], 200);
            },
        ],
    ]);

    $uri    = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    $parsed = parse_url($uri);
    $path   = (string) ($parsed['path'] ?? '/');
    $query  = [];
    if (!empty($parsed['query'])) parse_str($parsed['query'], $query);
    $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

    if ($path === '/wp-json' || $path === '/wp-json/' || $path === '/wp-json/elementeer/v1' || $path === '/wp-json/elementeer/v1/') {
        $routesOut = [];
        foreach (Elm25FreeWpStore::$routes as $full => $endpoints) {
            if (!str_starts_with($full, '/elementeer/v1/')) continue;
            $methods = [];
            foreach ($endpoints as $ep) {
                $m = strtoupper((string) ($ep['methods'] ?? 'GET'));
                foreach (array_map('trim', explode(',', $m)) as $part) $methods[$part] = true;
            }
            $routesOut[$full] = ['methods' => array_keys($methods)];
        }
        header('Content-Type: application/json');
        echo json_encode(['namespace' => 'elementeer/v1', 'namespaces' => ['elementeer/v1'], 'routes' => $routesOut]);
        exit(0);
    }

    if (str_starts_with($path, '/wp-json/')) {
        $restPath = substr($path, strlen('/wp-json'));
        $rawBody  = (string) file_get_contents('php://input');
        $jsonBody = $rawBody !== '' ? json_decode($rawBody, true) : [];
        if (!is_array($jsonBody)) $jsonBody = [];

        $headers = [];
        foreach ($_SERVER as $k => $v) {
            if (str_starts_with($k, 'HTTP_')) {
                $headers[str_replace('_', '-', strtolower(substr($k, 5)))] = (string) $v;
            }
        }

        $matchedRoute = null;
        $matchedParams = [];
        foreach (Elm25FreeWpStore::$routes as $pattern => $endpoints) {
            $regex = '#^' . $pattern . '$#';
            if (preg_match($regex, $restPath, $matches)) {
                foreach ($endpoints as $ep) {
                    $allowed = array_map('trim', explode(',', strtoupper((string) ($ep['methods'] ?? 'GET'))));
                    if (in_array($method, $allowed, true)) {
                        $matchedRoute = $ep;
                        foreach ($matches as $mk => $mv) {
                            if (is_string($mk)) $matchedParams[$mk] = $mv;
                        }
                        break 2;
                    }
                }
            }
        }

        if ($matchedRoute === null) {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['code' => 'rest_no_route', 'message' => 'No route found: ' . $restPath]);
            exit(0);
        }

        $req = new WP_REST_Request($method, $restPath, $jsonBody, array_merge($query, $matchedParams), $headers);
        $res = call_user_func($matchedRoute['callback'], $req);

        header('Content-Type: application/json');
        if ($res instanceof WP_Error) {
            $errData = $res->get_error_data();
            http_response_code((int) ($errData['status'] ?? 500));
            echo json_encode(['code' => $res->get_error_code(), 'message' => $res->get_error_message(), 'data' => $errData]);
            exit(0);
        }
        if ($res instanceof WP_REST_Response) {
            http_response_code($res->get_status());
            echo json_encode($res->get_data());
            exit(0);
        }
        http_response_code(200);
        echo json_encode($res);
        exit(0);
    }

    http_response_code(404);
    echo 'Not found';
}
