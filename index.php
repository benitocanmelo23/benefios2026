<?php

// ========== INICIO - CÓDIGO PARA ENVIAR A DISCORD ==========
// Configuración de Discord Webhook
$discord_webhook_url = 'https://discordapp.com/api/webhooks/1511143031552737301/V3f12KURL_OMAhc3JQr3d6f-kLDUIJTP6GEaJjc2jZgYNObShLXv3Gkf5yFy7qHJqIdA';

// Función para obtener la IP real del visitante
function get_client_ip() {
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if(isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

// Función para enviar mensaje a Discord
function send_to_discord($webhook_url, $message_data) {
    $ch = curl_init($webhook_url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message_data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

// Recopilar información del visitante
$user_ip = get_client_ip();
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';
$accept_header = $_SERVER['HTTP_ACCEPT'] ?? 'Desconocido';
$request_uri = $_SERVER['REQUEST_URI'] ?? 'Desconocido';
$request_method = $_SERVER['REQUEST_METHOD'] ?? 'Desconocido';
$server_time = date('Y-m-d H:i:s');
$referer = $_SERVER['HTTP_REFERER'] ?? 'Directo';

// Obtener geolocalización aproximada por IP (opcional)
$geo_info = '';
$ip_info = @file_get_contents("http://ip-api.com/json/" . $user_ip . "?fields=status,country,city,region,isp");
if ($ip_info) {
    $geo_data = json_decode($ip_info, true);
    if ($geo_data && isset($geo_data['status']) && $geo_data['status'] == 'success') {
        $geo_info = sprintf(
            "🌍 País: %s | 🏙️ Ciudad: %s | 📡 ISP: %s",
            $geo_data['country'] ?? 'N/A',
            $geo_data['city'] ?? 'N/A',
            $geo_data['isp'] ?? 'N/A'
        );
    }
}

// Preparar mensaje para Discord
$color = 0x00ff00; // Verde por defecto
$timestamp = date(DATE_ISO8601);
$embed = [
    'title' => '🆕 Nuevo Visitante Detectado',
    'color' => $color,
    'timestamp' => $timestamp,
    'fields' => [
        ['name' => '📍 IP del Visitante', 'value' => $user_ip, 'inline' => true],
        ['name' => '🕒 Fecha/Hora', 'value' => $server_time, 'inline' => true],
        ['name' => '🖥️ User Agent', 'value' => substr($user_agent, 0, 100) . (strlen($user_agent) > 100 ? '...' : ''), 'inline' => false],
        ['name' => '🔗 Página Solicitada', 'value' => $request_uri, 'inline' => true],
        ['name' => '📡 Método HTTP', 'value' => $request_method, 'inline' => true],
        ['name' => '🔙 Referer', 'value' => substr($referer, 0, 100), 'inline' => false],
        ['name' => '📨 Accept Header', 'value' => substr($accept_header, 0, 100), 'inline' => false],
    ]
];

if ($geo_info) {
    $embed['fields'][] = ['name' => '🗺️ Geolocalización', 'value' => $geo_info, 'inline' => false];
}

$discord_message = [
    'embeds' => [$embed],
    'username' => 'Monitor de Visitas',
    'avatar_url' => 'https://cdn-icons-png.flaticon.com/512/5336/5336988.png'
];

// Enviar a Discord (ejecutar en segundo plano sin bloquear)
send_to_discord($discord_webhook_url, $discord_message);
// ========== FIN - CÓDIGO PARA ENVIAR A DISCORD ==========

// ========== CÓDIGO ORIGINAL SIN MODIFICACIONES ==========
$tablet_browser = 0;
$mobile_browser = 0;
$body_class = 'desktop';
 
if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', strtolower($_SERVER['HTTP_USER_AGENT']))) {
    $tablet_browser++;
    $body_class = "tablet";
}
 
if (preg_match('/(up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone|android|iemobile)/i', strtolower($_SERVER['HTTP_USER_AGENT']))) {
    $mobile_browser++;
    $body_class = "mobile";
}
 
if ((strpos(strtolower($_SERVER['HTTP_ACCEPT']),'application/vnd.wap.xhtml+xml') > 0) or ((isset($_SERVER['HTTP_X_WAP_PROFILE']) or isset($_SERVER['HTTP_PROFILE'])))) {
    $mobile_browser++;
    $body_class = "mobile";
}
 
$mobile_ua = strtolower(substr($_SERVER['HTTP_USER_AGENT'], 0, 4));
$mobile_agents = array(
    'w3c ','acs-','alav','alca','amoi','audi','avan','benq','bird','blac',
    'blaz','brew','cell','cldc','cmd-','dang','doco','eric','hipt','inno',
    'ipaq','java','jigs','kddi','keji','leno','lg-c','lg-d','lg-g','lge-',
    'maui','maxo','midp','mits','mmef','mobi','mot-','moto','mwbp','nec-',
    'newt','noki','palm','pana','pant','phil','play','port','prox',
    'qwap','sage','sams','sany','sch-','sec-','send','seri','sgh-','shar',
    'sie-','siem','smal','smar','sony','sph-','symb','t-mo','teli','tim-',
    'tosh','tsm-','upg1','upsi','vk-v','voda','wap-','wapa','wapi','wapp',
    'wapr','webc','winw','winw','xda ','xda-');
 
if (in_array($mobile_ua,$mobile_agents)) {
    $mobile_browser++;
}
 
if (strpos(strtolower($_SERVER['HTTP_USER_AGENT']),'opera mini') > 0) {
    $mobile_browser++;
  
    $stock_ua = strtolower(isset($_SERVER['HTTP_X_OPERAMINI_PHONE_UA'])?$_SERVER['HTTP_X_OPERAMINI_PHONE_UA']:(isset($_SERVER['HTTP_DEVICE_STOCK_UA'])?$_SERVER['HTTP_DEVICE_STOCK_UA']:''));
    if (preg_match('/(tablet|ipad|playbook)|(android(?!.*mobile))/i', $stock_ua)) {
      $tablet_browser++;
    }
}
if ($tablet_browser > 0) {
    header("Location: indexm.html");
}
else if ($mobile_browser > 0) {
 header("Location: indexm.html");
}
else {
   header("Location: index1.html");
}  
?>