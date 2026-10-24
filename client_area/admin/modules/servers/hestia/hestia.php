<?php
if (!defined('WHMCS')) die('This file cannot be accessed directly');

/* ============================================================
 * Metadata
 * ========================================================== */
function hestia_MetaData() {
    return [
        'DisplayName'    => 'HestiaCP (Free / MIT)',
        'APIVersion'     => '1.1',
        'RequiresServer' => true,
    ];
}

/* ============================================================
 * Config Options
 * ========================================================== */
function hestia_ConfigOptions() {
    return [
        'Auto Add Domain' => [
            'Type'        => 'yesno',
            'Description' => 'When enabled, the service domain will be added during Create.',
            'Default'     => 'on',
        ],
        'Web Template' => [
            'Type'        => 'text',
            'Size'        => '25',
            'Description' => 'Optional web template for v-add-domain (leave blank for default).',
            'Default'     => '',
        ],
        'DNS Template' => [
            'Type'        => 'text',
            'Size'        => '25',
            'Description' => 'Optional DNS template (leave blank for default).',
            'Default'     => '',
        ],
        'Mail Domain' => [
            'Type'        => 'yesno',
            'Description' => 'If enabled, create mail domain for the service domain.',
            'Default'     => '',
        ],
    ];
}

/* ============================================================
 * Test Connection
 * ========================================================== */
function hestia_TestConnection(array $params) {
    try {
        $res = hestia_api_request($params, 'v-list-users', [], true);
        return $res['success'] ? ['success'=>true] : ['success'=>false,'error'=>$res['message']];
    } catch (\Throwable $e) {
        return ['success'=>false,'error'=>$e->getMessage()];
    }
}

/* ============================================================
 * Create / Suspend / Unsuspend / Terminate Account
 * ========================================================== */
function hestia_CreateAccount(array $params) {
    try {
        $password   = $params['password'] ?? '';
        $email      = $params['clientsdetails']['email'] ?? '';
        $firstName  = $params['clientsdetails']['firstname'] ?? '';
        $lastName   = $params['clientsdetails']['lastname'] ?? '';
        $domain     = $params['domain'] ?? '';
        $autoDomain = (bool)$params['configoption1'];
        $webTpl     = trim($params['configoption2'] ?? '');
        $dnsTpl     = trim($params['configoption3'] ?? '');
        $mailDomain = (bool)$params['configoption4'];

        if ($password===''||$email==='') throw new \RuntimeException('Missing required fields');

        $package = strtolower($params['productname'] ?? '');
        $package = in_array($package,['starter','basic','pro','business'],true)?$package:'default';

        $try=0; $maxTry=5; $username='';
        do {
            $username='u'.substr(bin2hex(random_bytes(8)),0,8);
            $res=hestia_api_request($params,'v-add-user',[$username,$password,$email,$package,$firstName,$lastName]);
            if($res['success']) { hestia_update_service_username($params,$username); break; }
            if(!hestia_is_user_already_exists($res)) return 'Failed to create user: '.$res['message'];
            $try++;
        } while($try<$maxTry);
        if(empty($res)||!$res['success']) return 'Failed to create user: could not find unique username';

        if($autoDomain && $domain) {
            $args=[$username,$domain,'',$webTpl,'',$dnsTpl,$mailDomain?'yes':'',''];
            $res2=hestia_api_request($params,'v-add-domain',$args);
            if(!$res2['success']&&!hestia_is_domain_already_exists($res2)) return 'User created but failed to add domain: '.$res2['message'];
        }

        return 'success';
    } catch (\Throwable $e) { return 'Exception during CreateAccount: '.$e->getMessage(); }
}

function hestia_SuspendAccount(array $params) { return hestia_simple_user_action($params,'v-suspend-user','suspend'); }
function hestia_UnsuspendAccount(array $params) { return hestia_simple_user_action($params,'v-unsuspend-user','unsuspend'); }
function hestia_TerminateAccount(array $params) { return hestia_simple_user_action($params,'v-delete-user','terminate'); }

function hestia_simple_user_action(array $params,string $cmd,string $action) {
    try {
        $username = trim($params['username'] ?? '');
        if($username==='') throw new \RuntimeException('Missing username');
        $res=hestia_api_request($params,$cmd,[$username]);
        if(!$res['success']) return "Failed to {$action} user: ".$res['message'];
        return 'success';
    } catch (\Throwable $e) { return "Exception during {$action} user: ".$e->getMessage(); }
}

/* ============================================================
 * Admin Custom Buttons (SSO + Package/Password)
 * ========================================================== */
function hestia_AdminCustomButtonArray() {
    return [
        'Login to HestiaCP' => 'hestia_AdminSSOLogin',
        'Change Package'     => 'hestia_ChangePackage',
        'Change Password'    => 'hestia_ChangePassword',
    ];
}

function hestia_AdminSSOLogin(array $params) {
    $url = hestia_sso_login_url($params);
    header("Location: ".$url);
    exit;
}

/* ============================================================
 * Change Password / Package
 * ========================================================== */
function hestia_ChangePassword(array $params) {
    try {
        $username=trim($params['username']??'');
        $password=$params['password']??'';
        if($username===''||$password==='') throw new \RuntimeException('Missing username/new password');
        $res=hestia_api_request($params,'v-change-user-password',[$username,$password]);
        if(!$res['success']) return 'Failed to change password: '.$res['message'];
        return 'success';
    } catch (\Throwable $e) { return 'Exception during ChangePassword: '.$e->getMessage(); }
}

function hestia_ChangePackage(array $params) {
    try {
        $username=trim($params['username']??'');
        if($username==='') throw new \RuntimeException('Missing username');
        $tier=strtolower($params['productname']??'');
        $newPkg='default';
        foreach(['starter','basic','pro','business'] as $k) { if(strpos($tier,$k)!==false){$newPkg=$k;break;} }
        $res=hestia_api_request($params,'v-change-user-package',[$username,$newPkg]);
        if(!$res['success']) return 'Failed to change package: '.$res['message'];
        return 'success';
    } catch (\Throwable $e) { return 'Exception during ChangePackage: '.$e->getMessage(); }
}

/* ============================================================
 * Client Area (SSO Button + Info)
 * ========================================================== */
function hestia_ClientArea(array $params) {
    $username=htmlspecialchars($params['username']??'',ENT_QUOTES);
    $domain=htmlspecialchars($params['domain']??'',ENT_QUOTES);
    $ssoLoginUrl = hestia_sso_login_url($params);

    $content='<div class="card"><div class="card-body">';
    $content.="<h3>HestiaCP Service</h3>";
    $content.="<p><strong>Username:</strong> {$username}</p>";
    $content.="<p><strong>Domain:</strong> {$domain}</p>";
    $content.="<p><a href='{$ssoLoginUrl}' target='_blank' class='btn btn-primary'>Login to HestiaCP</a></p>";
    $content.='</div></div>';

    return [
        'tabOverviewReplacementTemplate'=>'global',
        'templateVariables'=>[
            'content'=>$content,
            'username'=>$username,
            'domain'=>$domain,
            'ssoLoginUrl'=>$ssoLoginUrl
        ],
    ];
}

/* ============================================================
 * SSO URL Generator (with token)
 * ========================================================== */
function hestia_sso_login_url(array $params): string {
    $username = $params['username'] ?? '';
    if (!$username) return '#';

    $host   = $params['serverhostname'] ?: $params['serverip'];
    $port   = $params['serverport'] ?: '8083';
    $scheme = !empty($params['serversecure']) ? 'https' : 'http';

    // Generate token (short-lived)
    $token = bin2hex(random_bytes(32));
    $expire = time() + 300; // 5 minutes validity
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=whmcs;charset=utf8mb4','whmcs_user','whmcs_pass');
        $stmt = $pdo->prepare("INSERT INTO hestia_tokens (username, token, expire) VALUES (?, ?, ?)");
        $stmt->execute([$username, $token, $expire]);
    } catch (PDOException $e) {
        return '#';
    }

    return "{$scheme}://{$host}:{$port}/whmcs_sso.php?user={$username}&token={$token}";
}

/* ============================================================
 * Helpers (API Request, Username Update, Exists Checks)
 * ========================================================== */
function hestia_update_service_username(array $params, string $username): void {
    try {
        if (function_exists('localAPI')) {
            @localAPI('UpdateClientProduct', [
                'serviceid'       => $params['serviceid'] ?? 0,
                'serviceusername' => $username,
            ]);
        }
    } catch (\Throwable $e) {}
}

function hestia_api_request(array $params, string $cmd, array $args = [], bool $allowNonZero = false): array {
    $base = rtrim(hestia_base_url($params), '/') . '/api/';
    $user = $params['serverusername'] ?? '';
    $pass = $params['serverpassword'] ?? '';
    $post = ['cmd'=>$cmd,'returncode'=>'yes','json'=>'yes','user'=>$user,'password'=>$pass];
    foreach($args as $i=>$arg) $post['arg'.($i+1)] = (string)$arg;

    $ch=curl_init($base);
    curl_setopt($ch,CURLOPT_POST,true);
    curl_setopt($ch,CURLOPT_POSTFIELDS,http_build_query($post));
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    curl_setopt($ch,CURLOPT_TIMEOUT,30);
    if(!empty($params['serversecure'])) { curl_setopt($ch,CURLOPT_SSL_VERIFYPEER,false); curl_setopt($ch,CURLOPT_SSL_VERIFYHOST,0); }
    $response=curl_exec($ch);
    $errno=curl_errno($ch); $err=curl_error($ch);
    curl_close($ch);

    if($errno) return ['success'=>false,'message'=>'cURL error: '.$err];
    if($response===false) return ['success'=>false,'message'=>'Empty response from Hestia API'];
    $data=json_decode($response,true);
    if(json_last_error()===JSON_ERROR_NONE && is_array($data)){
        if(isset($data['code'])) return ['success'=>((int)$data['code']===0)||$allowNonZero,'message'=>$data['message']??$response,'raw'=>$data];
        if(isset($data['status'])) return ['success'=>($data['status']==='ok')||$allowNonZero,'message'=>$data['message']??$response,'raw'=>$data];
        return ['success'=>!isset($data['error'])||$allowNonZero,'message'=>$data['error']??$response,'raw'=>$data];
    }
    $trim = trim((string)$response);
    if($trim==='0'||$allowNonZero) return ['success'=>true,'message'=>'OK','raw'=>$trim];
    return ['success'=>false,'message'=>'API error: '.$trim,'raw'=>$trim];
}

function hestia_is_user_already_exists(array $res): bool {
    $msg = strtolower($res['message'] ?? '');
    return strpos($msg,'exist')!==false||strpos($msg,'already')!==false;
}
function hestia_is_domain_already_exists(array $res): bool {
    $msg = strtolower($res['message'] ?? '');
    return strpos($msg,'exist')!==false||strpos($msg,'already')!==false;
}

function hestia_base_url(array $params): string {
    $secure = !empty($params['serversecure']);
    $host = $params['serverhostname'] ?: $params['serverip'];
    $port = $params['serverport'] ?: '8083';
    $scheme = $secure?'https':'http';
    return "{$scheme}://{$host}:{$port}";
}

