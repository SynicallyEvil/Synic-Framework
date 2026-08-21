<?php

use App\Controllers\HomeController;
use App\Middleware\StartSession;
use App\Middleware\VerifyCsrf;
use Synic\Core\Http\Request;
use Synic\Core\Routing\Router;

/** @var Router $router */
$router = app(Router::class);
$router->aliasMiddleware('session', StartSession::class);
$router->aliasMiddleware('csrf', VerifyCsrf::class);
$router->aliasMiddleware('auth', \Synic\Packages\Auth\Middleware\Authenticate::class);

$router->get('/', [HomeController::class, 'index'])->name('home');
$router->get('/hello/{name}', [HomeController::class, 'hello'])->name('hello');

$router->get('/tests', function () {
    return view('tests.index', ['tests' => [
        ['title'=>'Framework','description'=>'Bootstrap, container, config, URLs, assets and CSRF.','url'=>route('tests.framework')],
        ['title'=>'Routing + URLs','description'=>'Root/subdirectory detection and named-route generation.','url'=>route('tests.routing')],
        ['title'=>'Request','description'=>'Raw URI, detected base path and router-relative path.','url'=>route('tests.request')],
        ['title'=>'PHP + Server','description'=>'PHP version, extensions and writable storage.','url'=>route('tests.php')],
        ['title'=>'Database','description'=>'Database connectivity and a portable query probe.','url'=>route('tests.database')],
        ['title'=>'Validation + CSRF','description'=>'Protected POST form and validation.','url'=>route('tests.form')],
        ['title'=>'Session','description'=>'Session middleware and persistence.','url'=>route('tests.session')],
        ['title'=>'Responses','description'=>'JSON and subdirectory-safe redirects.','url'=>route('tests.response')],
        ['title'=>'Security','description'=>'CSRF, password hashing and escaping.','url'=>route('tests.security')],
        ['title'=>'Frontend','description'=>'Assets, forms, generators, HTMX and Live primitives.','url'=>route('tests.frontend')],
        ['title'=>'Advanced','description'=>'Observability, packages, deployment and DevTools JSON.','url'=>route('tests.advanced')],
        ['title'=>'Platform Expansion','description'=>'ORM, auth, installer, packages, cache, testing and legacy bridges.','url'=>route('tests.platform')],
        ['title'=>'Deep Framework Features','description'=>'Deeper ORM, Auth, Admin CRUD and Synic Live behavior.','url'=>route('tests.depth')],
        ['title'=>'Synic Admin','description'=>'Metadata-driven admin resources and tables.','url'=>route('tests.admin')],
        ['title'=>'Synic Live','description'=>'Signed server-driven interactive component round trips.','url'=>route('tests.live')],
        ['title'=>'Package Discovery','description'=>'JSON list of discovered first-party package manifests.','url'=>route('tests.packages')],
        ['title'=>'Installer','description'=>'Runtime readiness checks for zero-Composer installs.','url'=>route('tests.installer')],
        ['title'=>'Operations','description'=>'Routes, packages, production checks, PHP/PDO and log readiness.','url'=>route('tests.ops')],
        ['title'=>'Docs Browser','description'=>'Browse the bundled Markdown documentation from Synic itself.','url'=>route('tests.docs')],
        ['title'=>'Stability 0.9','description'=>'Compatibility, security headers, upgrade readiness and stabilization checks.','url'=>route('tests.stability')],
        ['title'=>'JSON API','description'=>'Basic application/json response.','url'=>route('api.status')],
    ]]);
})->name('tests.index');

$router->get('/tests/framework', function () {
    $base = app_base_path();
    return view('tests.framework', ['checks'=>[
        'Router dispatched this page'=>['passed'=>true,'details'=>request()->path()],
        'APP_NAME config loaded'=>['passed'=>(bool)config('app.name'),'details'=>(string)config('app.name')],
        'Container resolves Application'=>['passed'=>app() instanceof \Synic\Core\Application,'details'=>get_class(app())],
        'Current base path detected'=>['passed'=>request()->basePath()===$base,'details'=>$base?:'/'],
        'Home URL includes base path'=>['passed'=>route('home')===url('/'),'details'=>route('home')],
        'Named parameter route works'=>['passed'=>route('hello',['name'=>'Synic'])===url('/hello/Synic'),'details'=>route('hello',['name'=>'Synic'])],
        'Asset URL includes base path'=>['passed'=>asset('assets/synic.css')===url('/assets/synic.css'),'details'=>asset('assets/synic.css')],
        'CSRF token generated'=>['passed'=>strlen(csrf_token())===64,'details'=>'64-character token'],
    ]]);
})->middleware('session')->name('tests.framework');

$router->get('/tests/routing', function () {
    $cases = [
        'Root document root'=>[['REQUEST_URI'=>'/tests/framework','SCRIPT_NAME'=>'/index.php'],''],
        'Subdirectory fallback'=>[['REQUEST_URI'=>'/synic/tests/framework','SCRIPT_NAME'=>'/synic/public/index.php'],'/synic'],
        'Nested subdirectory fallback'=>[['REQUEST_URI'=>'/tools/synic/tests/framework','SCRIPT_NAME'=>'/tools/synic/public/index.php'],'/tools/synic'],
        'Direct public directory'=>[['REQUEST_URI'=>'/synic/public/tests/framework','SCRIPT_NAME'=>'/synic/public/index.php'],'/synic/public'],
    ];
    $checks=[];
    foreach($cases as $label=>[$server,$expected]) { $actual=Request::detectBasePath($server); $checks[$label]=['passed'=>$actual===$expected,'details'=>"expected {$expected}, got {$actual}"]; }
    $checks['Live named route generation']=['passed'=>route('hello',['name'=>'A B'])===url('/hello/A%20B'),'details'=>route('hello',['name'=>'A B'])];
    $checks['Query-string generation']=['passed'=>str_contains(route('hello',['name'=>'Synic'],['demo'=>1]),'?demo=1'),'details'=>route('hello',['name'=>'Synic'],['demo'=>1])];
    $checks['Already-based URL is not doubled']=['passed'=>url(route('tests.index'))===route('tests.index'),'details'=>url(route('tests.index'))];
    return view('tests.routing',['checks'=>$checks]);
})->name('tests.routing');

$router->get('/tests/request', function(Request $request) {
    return view('tests.request',['values'=>[
        'Raw request URI'=>$request->requestUri(),
        'Detected application base path'=>$request->basePath()?:'/',
        'Router path'=>$request->path(),
        'HTTP method'=>$request->method(),
        'SCRIPT_NAME'=>(string)$request->server('SCRIPT_NAME',''),
        'PHP_SELF'=>(string)$request->server('PHP_SELF',''),
        'Generated home URL'=>route('home'),
        'Generated asset URL'=>asset('assets/synic.css'),
    ]]);
})->name('tests.request');

$router->get('/tests/php', function() {
    return view('tests.php',['checks'=>[
        'PHP 8.2 or newer'=>['passed'=>version_compare(PHP_VERSION,'8.2.0','>='),'details'=>PHP_VERSION],
        'PDO extension loaded'=>['passed'=>extension_loaded('pdo'),'details'=>extension_loaded('pdo')?(implode(', ',\PDO::getAvailableDrivers())?:'PDO loaded; no drivers'):'missing'],
        'JSON extension loaded'=>['passed'=>extension_loaded('json'),'details'=>extension_loaded('json')?'loaded':'missing'],
        'OpenSSL extension loaded'=>['passed'=>extension_loaded('openssl'),'details'=>extension_loaded('openssl')?OPENSSL_VERSION_TEXT:'missing'],
        'mbstring extension loaded'=>['passed'=>extension_loaded('mbstring'),'details'=>extension_loaded('mbstring')?'loaded':'optional/missing'],
        'storage/ is writable'=>['passed'=>is_writable(base_path('storage')),'details'=>base_path('storage')],
        'Built-in autoloader available'=>['passed'=>class_exists(\Synic\Core\Application::class),'details'=>'Composer is not required'],
    ]]);
})->name('tests.php');

$router->get('/tests/database', function() {
    try {
        $probe=db()->query('SELECT 1 AS synic_connection_test');
        $details=['connection_probe'=>$probe];
        if(config('database.default')==='sqlite') {
            $path=config('database.connections.sqlite.database'); if(!is_file($path)) touch($path);
            db()->execute('CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL, email TEXT NOT NULL)');
            if(!db()->table('users')->first()) db()->table('users')->insert(['name'=>'Synic Test User','email'=>'test@synic.local']);
            $details['query_builder_users']=db()->table('users')->limit(10)->get();
        }
        return view('tests.database',['rows'=>$details,'error'=>null]);
    } catch(Throwable $e) { return view('tests.database',['rows'=>[],'error'=>$e->getMessage()]); }
})->name('tests.database');

$router->get('/tests/form',fn()=>view('tests.form',['result'=>null]))->middleware('session')->name('tests.form');
$router->post('/tests/form',function(Request $request){
    try { $data=validate($request->all(),['email'=>'required|email','name'=>'required|min:2']); return view('tests.form',['result'=>['ok'=>true,'message'=>'Validation and CSRF passed.','data'=>$data]]); }
    catch(Throwable $e){ return view('tests.form',['result'=>['ok'=>false,'error'=>$e->getMessage()]]); }
})->middleware(['session','csrf']);

$router->get('/tests/session',function(){ $_SESSION['synic_test_count']=(int)($_SESSION['synic_test_count']??0)+1; return view('tests.session',['count'=>$_SESSION['synic_test_count'],'sessionId'=>session_id()]); })->middleware('session')->name('tests.session');
$router->get('/tests/response',fn()=>view('tests.response'))->name('tests.response');
$router->get('/tests/response/json',fn()=>json(['ok'=>true,'type'=>'json','base_path'=>app_base_path(),'self'=>route('tests.response.json')]))->name('tests.response.json');
$router->get('/tests/response/redirect',fn()=>redirect(route('tests.index')))->name('tests.response.redirect');

$router->get('/tests/security',function(){
    $hasher=new \Synic\Packages\Auth\PasswordHasher(); $hash=$hasher->make('synic-security-test'); $unsafe='<script>alert("x")</script>'; $escaped=htmlspecialchars($unsafe,ENT_QUOTES,'UTF-8');
    return view('tests.security',['checks'=>[
        'CSRF token length'=>['passed'=>strlen(csrf_token())===64,'details'=>'64 hex characters'],
        'Password hash verifies'=>['passed'=>$hasher->check('synic-security-test',$hash),'details'=>password_get_info($hash)['algoName']??'password_hash'],
        'Password hash rejects wrong password'=>['passed'=>!$hasher->check('wrong',$hash),'details'=>'expected rejection'],
        'HTML escaping neutralizes tags'=>['passed'=>!str_contains($escaped,'<script>'),'details'=>$escaped],
        'APP_DEBUG value visible'=>['passed'=>true,'details'=>config('app.debug')?'true (development only)':'false'],
    ]]);
})->middleware('session')->name('tests.security');

$router->get('/api/status',fn()=>json(['ok'=>true,'framework'=>'Synic','php'=>PHP_VERSION,'environment'=>config('app.env'),'base_path'=>app_base_path()]))->name('api.status');

$router->get('/tests/advanced',function(){
    $health=(new \Synic\Packages\Observability\HealthRegistry())->add('storage',fn()=>is_writable(base_path('storage')))->add('pdo',fn()=>extension_loaded('pdo'));
    $hasher=new \Synic\Packages\Auth\PasswordHasher(); $hash=$hasher->make('synic-test'); $manifest=new \Synic\Packages\Packages\PackageManifest('synic/test','1.0.0',['ext-json']);
    return json(['ok'=>true,'base_path'=>app_base_path(),'health'=>$health->run(),'password_hashing'=>$hasher->check('synic-test',$hash),'package_requirements'=>$manifest->check(),'devtools'=>\Synic\Packages\DevTools\Inspector::summary(),'production_checks'=>\Synic\Packages\Deployment\ProductionCheck::run(base_path())]);
})->name('tests.advanced');

$router->get('/tests/frontend',function() use($router){
    $types=(new \Synic\Packages\Frontend\Types\TypeScriptGenerator())->interface('DemoUser',['id'=>'int','name'=>'string','active'=>'bool']);
    $routeTs=(new \Synic\Packages\Frontend\Types\RouteTypeGenerator())->generate($router->routes()); $api=(new \Synic\Packages\Frontend\Api\ApiClientGenerator())->generate();
    $form=\Synic\Packages\Frontend\Forms\Form::open('/tests/form').\Synic\Packages\Frontend\Forms\Form::input('name','Synic').\Synic\Packages\Frontend\Forms\Form::close();
    return view('tests.frontend',['checks'=>[
        'Static asset manager follows base path'=>asset('assets/synic.css')===url('/assets/synic.css'),
        'TypeScript model generator'=>str_contains($types,'interface DemoUser'),
        'TypeScript route generator'=>str_contains($routeTs,'routes'),
        'API client generator'=>str_contains($api,'synicFetch'),
        'Form helper adds CSRF'=>str_contains($form,'_token'),
        'Form action follows base path'=>str_contains($form,'action="'.route('tests.form').'"'),
        'HTMX detection helper loaded'=>class_exists(\Synic\Packages\Frontend\Htmx\Htmx::class),
        'Live component base loaded'=>class_exists(\Synic\Packages\Frontend\Live\LiveComponent::class),
        'Page bridge loaded'=>class_exists(\Synic\Packages\Frontend\Pages\Page::class),
    ],'generatedType'=>$types,'generatedForm'=>$form]);
})->middleware('session')->name('tests.frontend');

/* -------------------------------------------------------------------------
 | Platform expansion diagnostics: ORM/Auth/Admin/Live/Installer/etc.
 | These routes are intentionally demonstrative and can be removed in prod.
 * ------------------------------------------------------------------------- */
$router->get('/tests/platform', function () use ($app) {
    $checks = [];
    $add = static function (string $name, bool $passed, mixed $details = '') use (&$checks): void {
        $checks[$name] = ['passed' => $passed, 'details' => is_scalar($details) ? (string)$details : json_encode($details)];
    };

    $installer = app(\Synic\Packages\Installer\Installer::class);
    $requirements = $installer->requirements();
    $add('Installer runtime checks execute', count($requirements) >= 5, count($requirements) . ' checks');
    $add('Installer generates secure app keys', str_starts_with($installer->generateKey(), 'base64:'), 'base64 key');

    $packages = app(\Synic\Packages\Packages\PackageRegistry::class)->all();
    $add('Package discovery', count($packages) >= 5, count($packages) . ' manifests');

    $hasher = new \Synic\Packages\Auth\PasswordHasher();
    $users = [['id'=>1,'email'=>'dev@synic.local','password'=>$hasher->make('secret')]];
    $provider = new \Synic\Packages\Auth\ArrayUserProvider($users);
    $add('Replaceable auth provider', $provider->validateCredentials($users[0], ['password'=>'secret']), 'ArrayUserProvider');

    $permissions = (new \Synic\Packages\Auth\PermissionManager())->role('admin',['admin.*'])->assign(1,'admin');
    $add('Roles + wildcard permissions', $permissions->can(1,'admin.users.edit'), implode(',',$permissions->roles(1)));

    $secret = 'JBSWY3DPEHPK3PXP'; $code = \Synic\Packages\Auth\Totp::code($secret, 1111111111);
    $add('TOTP 2FA primitive', \Synic\Packages\Auth\Totp::verify($secret,$code,0,1111111111), $code);

    $cache = app(\Synic\Packages\Performance\FileCache::class); $cache->put('diagnostic','works',30);
    $add('File cache round-trip', $cache->get('diagnostic') === 'works', 'storage/framework/cache/data');

    $profiler = app(\Synic\Packages\Observability\Profiler::class); $profiler->start('demo'); usleep(1000); $duration=$profiler->stop('demo');
    $add('Profiler timing', $duration > 0, round($duration,2).' ms');

    $legacy = new \Synic\Packages\Legacy\LegacyConfig(['LEGACY_NAME'=>'Synic']);
    $add('Legacy config bridge', $legacy->get('LEGACY_NAME') === 'Synic', $legacy->get('LEGACY_NAME'));

    $client = new \Synic\Packages\Testing\TestClient($app, app_base_path());
    $add('In-process HTTP test client', $client->get('/api/status')->status(200), 'GET /api/status');

    try {
        $pdo = db()->pdo();
        db()->execute('CREATE TABLE IF NOT EXISTS synic_orm_test (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL)');
        $rows = db()->table('synic_orm_test')->paginate(1,5);
        $add('Query builder pagination', isset($rows['total'],$rows['data']), $rows['total'].' rows');
    } catch (Throwable $e) {
        $add('Query builder pagination', false, 'Database unavailable: '.$e->getMessage());
    }

    return view('tests.platform', ['checks'=>$checks]);
})->name('tests.platform');

$router->get('/tests/depth', function () {
    $checks = [];
    $add = static function (string $name, bool $passed, mixed $details = '') use (&$checks): void {
        $checks[$name] = ['passed'=>$passed,'details'=>is_scalar($details)?(string)$details:json_encode($details)];
    };

    $hasher = new \Synic\Packages\Auth\PasswordHasher();
    $users = [['id'=>7,'email'=>'depth@synic.local','password'=>$hasher->make('secret')]];
    $provider = new \Synic\Packages\Auth\ArrayUserProvider($users);
    $manager = new \Synic\Packages\Auth\AuthManager($provider, '_synic_depth_auth');
    $add('Auth provider validates hashed passwords', $provider->validateCredentials($users[0], ['password'=>'secret']), 'replaceable UserProvider');
    $add('DatabaseUserProvider is available', class_exists(\Synic\Packages\Auth\DatabaseUserProvider::class), 'ORM-backed first-party adapter');
    $add('Auth middleware is available', class_exists(\Synic\Packages\Auth\Middleware\Authenticate::class), 'route middleware');

    $resource = new \App\Admin\UserResource();
    $fields = $resource->fields();
    $add('Admin resource validation metadata', count($fields) >= 4, count($fields).' fields');
    $add('Admin CRUD controller available', class_exists(\Synic\Packages\Admin\AdminController::class), 'generic create/read/update/delete controller');

    $registry = new \Synic\Packages\Frontend\Live\LiveRegistry();
    $registry->register('counter', \App\Live\Counter::class);
    $signer = new \Synic\Packages\Frontend\Live\LiveSigner('depth-test-key');
    $component = $registry->resolve('counter');
    $state = $component->state();
    $payload = ['component'=>'counter','action'=>'increment','updates'=>['message'=>'Bound from browser'],'state'=>$state,'signature'=>$signer->sign('counter',$state)];
    $result = (new \Synic\Packages\Frontend\Live\LiveEndpoint($registry,$signer))->dispatch($payload);
    $json = json_decode($result->content,true);
    $add('Live model binding', ($json['state']['message']??'') === 'Bound from browser', $json['state']['message']??'');
    $add('Live explicit action execution', ($json['state']['count']??0) === 1, 'count='.($json['state']['count']??'?'));
    $add('Live browser events', ($json['events'][0]['name']??'') === 'counter:changed', $json['events'][0]['name']??'none');

    $bad = ['component'=>'counter','action'=>'render','state'=>$state,'signature'=>$signer->sign('counter',$state)];
    $rejected = (new \Synic\Packages\Frontend\Live\LiveEndpoint($registry,$signer))->dispatch($bad);
    $add('Live blocks unexposed public methods', $rejected->status === 400, 'HTTP '.$rejected->status);

    $add('ModelQuery hydration layer available', class_exists(\Synic\Core\Database\ModelQuery::class), 'with(), paginate(), hydrated models');
    $add('ORM eager relation classes available', method_exists(\Synic\Packages\Orm\Relations\HasMany::class,'eagerLoad') && method_exists(\Synic\Packages\Orm\Relations\BelongsTo::class,'eagerLoad'), 'batched eager loading');

    return view('tests.platform', ['checks'=>$checks]);
})->name('tests.depth');

$router->get('/tests/admin', function () {
    $registry = app(\Synic\Packages\Admin\AdminRegistry::class);
    $registry->register('users', new \App\Admin\UserResource());
    $renderer = new \Synic\Packages\Admin\AdminRenderer();
    $adminHtml = $renderer->index($registry);
    try { $resourceHtml = $renderer->table($registry->get('users')); }
    catch (Throwable $e) { $resourceHtml = '<p>Database-backed table unavailable: <code>'.htmlspecialchars($e->getMessage()).'</code></p>'; }
    return view('tests.admin', compact('adminHtml','resourceHtml'));
})->name('tests.admin');

$router->get('/tests/live', function () {
    $registry = app(\Synic\Packages\Frontend\Live\LiveRegistry::class);
    $registry->register('counter', \App\Live\Counter::class);
    $component = $registry->resolve('counter');
    $snapshot = $component->snapshot();
    $snapshot['signature'] = app(\Synic\Packages\Frontend\Live\LiveSigner::class)->sign('counter',$snapshot['state']);
    return view('tests.live', ['snapshot'=>$snapshot]);
})->name('tests.live');

$router->post('/_synic/live', function (Request $request) {
    $registry = app(\Synic\Packages\Frontend\Live\LiveRegistry::class);
    $registry->register('counter', \App\Live\Counter::class);
    $endpoint = new \Synic\Packages\Frontend\Live\LiveEndpoint($registry, app(\Synic\Packages\Frontend\Live\LiveSigner::class));
    return $endpoint->dispatch($request->json());
})->middleware(['session','csrf'])->name('live.dispatch');

$router->get('/tests/packages', fn()=>json([
    'ok'=>true,
    'packages'=>app(\Synic\Packages\Packages\PackageRegistry::class)->all(),
]))->name('tests.packages');

$router->get('/tests/installer', fn()=>json([
    'ok'=>true,
    'ready'=>app(\Synic\Packages\Installer\Installer::class)->ready(),
    'requirements'=>app(\Synic\Packages\Installer\Installer::class)->requirements(),
]))->name('tests.installer');

$router->get('/tests/ops', function () use ($app) {
    return view('tests.ops', ['snapshot'=>(new \Synic\Packages\Ops\OpsDashboard($app))->snapshot()]);
})->name('tests.ops');

$router->get('/tests/docs', function () {
    $docs = new \Synic\Packages\Docs\DocsRepository(base_path('docs'));
    return view('tests.docs', ['pages'=>$docs->pages()]);
})->name('tests.docs');

$router->get('/tests/docs/{name}', function (string $name) {
    $docs = new \Synic\Packages\Docs\DocsRepository(base_path('docs'));
    $markdown = $docs->read($name);
    if ($markdown === null) return response('<h1>404</h1><p>Documentation page not found.</p>',404);
    return view('tests.docpage', compact('name','markdown'));
})->name('tests.docs.page');



$router->get('/tests/stability', function () {
    $checks=[];
    $add=static function(string $name,bool $passed,mixed $details='') use (&$checks):void {
        $checks[$name]=['passed'=>$passed,'details'=>is_scalar($details)?(string)$details:json_encode($details)];
    };
    $compat=(new \Synic\Packages\Stability\CompatibilityReport())->run(base_path());
    $add('Synic version is 0.9.x',str_starts_with(\Synic\Core\Support\Version::VERSION,'0.9.'),\Synic\Core\Support\Version::VERSION);
    $add('Compatibility matrix healthy',(new \Synic\Packages\Stability\CompatibilityReport())->healthy($compat),'PHP '.PHP_VERSION);
    $audit=new \Synic\Packages\Security\SecurityAudit();
    $security=$audit->run(base_path()); $score=$audit->score($security);
    $add('Security audit available',$score['total']>=8,$score['passed'].'/'.$score['total'].' checks pass in current environment');
    $response=response('headers'); \Synic\Packages\Security\SecurityHeaders::apply($response,(array)config('security.headers',[]));
    $add('Security headers applied',($response->headers['X-Content-Type-Options']??'')==='nosniff','nosniff + SAMEORIGIN + referrer policy');
    $upgrade=(new \Synic\Packages\Stability\UpgradeChecker())->check(base_path());
    $add('Upgrade checker available',($upgrade['framework_version']??'')===\Synic\Core\Support\Version::VERSION,$upgrade['recommendation']??'');
    $bench=(new \Synic\Packages\Benchmarks\BenchmarkRunner())->measure('closure',static fn()=>1+1,100);
    $add('Benchmark harness works',($bench['iterations']??0)===100,($bench['avg_ms']??0).' ms/op');
    $deprecations=new \Synic\Packages\Stability\DeprecationRegistry(); $deprecations->add('old.example','new.example','1.0');
    $add('Deprecation registry works',$deprecations->has('old.example'),'removal target 1.0');
    $add('Root/subdirectory regression case',($compat['routing_base_paths']['subdirectory']??false)===true,'/synic -> application-relative routes');
    return view('tests.platform',['checks'=>$checks]);
})->name('tests.stability');

// Optional production Admin routes. They are disabled by default and should
// only be enabled after authentication is configured for the application.
if ((bool) config('admin.enabled', false)) {
    $adminRegistry = app(\Synic\Packages\Admin\AdminRegistry::class);
    $adminRegistry->register('users', \App\Admin\UserResource::class);
    $router->get('/admin', [\Synic\Packages\Admin\AdminController::class, 'index'])->middleware(['session','auth'])->name('admin.index');
    $router->get('/admin/{resource}', [\Synic\Packages\Admin\AdminController::class, 'show'])->middleware(['session','auth'])->name('admin.resource');
    $router->get('/admin/{resource}/create', [\Synic\Packages\Admin\AdminController::class, 'create'])->middleware(['session','auth'])->name('admin.create');
    $router->post('/admin/{resource}', [\Synic\Packages\Admin\AdminController::class, 'store'])->middleware(['session','csrf','auth'])->name('admin.store');
    $router->get('/admin/{resource}/{id}/edit', [\Synic\Packages\Admin\AdminController::class, 'edit'])->middleware(['session','auth'])->name('admin.edit');
    $router->patch('/admin/{resource}/{id}', [\Synic\Packages\Admin\AdminController::class, 'update'])->middleware(['session','csrf','auth'])->name('admin.update');
    $router->delete('/admin/{resource}/{id}', [\Synic\Packages\Admin\AdminController::class, 'destroy'])->middleware(['session','csrf','auth'])->name('admin.destroy');
}

$router->get('/install', function () {
    $wizard = new \Synic\Packages\Installer\WebInstaller(app(\Synic\Packages\Installer\Installer::class), base_path());
    return view('installer.index', ['available'=>$wizard->available(), 'requirements'=>app(\Synic\Packages\Installer\Installer::class)->requirements()]);
})->name('installer.index');

$router->post('/install', function (Request $request) {
    $wizard = new \Synic\Packages\Installer\WebInstaller(app(\Synic\Packages\Installer\Installer::class), base_path());
    try { $result = $wizard->install($request->all()); return view('installer.done', compact('result')); }
    catch (Throwable $e) { return response('<h1>Installer error</h1><p>'.htmlspecialchars($e->getMessage()).'</p>', 400); }
})->middleware(['session','csrf'])->name('installer.store');
