<?php
// CORS support
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");

require_once(dirname(__FILE__) . '/../framework/_common/Class.Config.php');
$_c = new Configuration();
require_once(dirname(__FILE__) . '/../framework/_lib/handler/Class.Error.Handler.php');
require_once(dirname(__FILE__) . '/../framework/_lib/propagate/Class.Propagate.php');
require_once(dirname(__FILE__) . '/../framework/_lib/messages/Class.Messages.php');
require_once(dirname(__FILE__) . '/../framework/_lib/curl/Class.Curl.php');
require_once(dirname(__FILE__) . '/../framework/_lib/session/Class.Session.php');
require_once(dirname(__FILE__) . '/../framework/_lib/functions/Class.Functions.php');
require_once(dirname(__FILE__) . '/../framework/_lib/validate/Class.Validate.php');
require_once(dirname(__FILE__) . '/../framework/_lib/mails/Class.Sender.Smtp.php');
require_once(dirname(__FILE__) . '/../framework/_lib/crypt/Class.Crypt.php');
require_once(dirname(__FILE__) . '/../framework/_lib/crypt/Class.Secure.Crypt.php');
require_once(dirname(__FILE__) . '/../framework/_lib/ip/Class.Ip.php');
require_once(dirname(__FILE__) . '/../framework/_lib/token/Class.Token.php');
require_once(dirname(__FILE__) . '/../framework/_lib/cookie/Class.Abstract.Cookie.php');
require_once(dirname(__FILE__) . '/../framework/_lib/cookie/Class.Cookie.php');

$_e = new ErrorHandler();
$_p = new Propagate();
$_m = new Messages();
$_r = new Curl();
$_s = new Session();
$_f = new Functions();
$_t = new Token();
$_y = new Crypt();

function cpsApiEncryptPasswordSc1($password)
{
  if (!defined('CPS_SECURE_CRYPT_MASTER_PASSWORD') || CPS_SECURE_CRYPT_MASTER_PASSWORD === '') {
    throw new RuntimeException('Secure password encryption is not configured.');
  }

  $secureCrypt = new SecureCrypt(CPS_SECURE_CRYPT_MASTER_PASSWORD);
  return 'SC1:' . $secureCrypt->encrypt($password);
}

# Recuperamos valores por querystring
$_p->setFilter(true);

## Generamos Token
$_t->setChars(true, true, true, false);
$_t->setLength(20, 20);

$error = false;
$errors = array();
$_debug = true;

# URL webservices
$webservices = array('URL' => CONFIG_URL_WEBSERVICES);

# SESSION / TOKEN
require_once(dirname(__FILE__) . '/../_sessions_token.php');

# RECORDS en archivos fisicos formato JSON
require_once(dirname(__FILE__) . '/../_common_static_json.php');

$metodo = $_SERVER["REQUEST_METHOD"];
$request_uri_array = explode("/", $_SERVER["REQUEST_URI"]);
$ruta = end($request_uri_array);
$datos = json_decode(file_get_contents("php://input"));

if (empty($metodo) || empty($ruta) || empty($datos) || empty($datos->data->controller) || empty($datos->data->action)) {
  $sin = array(htmlentities('Empty data'));
  $data = array(
    'error' => true,
    'controller' => !empty($datos->data->controller) ? $datos->data->controller : '',
    'action' => !empty($datos->data->action) ? $datos->data->action : '',
    'message' => $sin,
    'data' => '',
  );
  $tpl_main = json_encode($data);
} else {

  // Recuperamos valores 
  $_p->setFilter(true);

  $controller = !empty($datos->data->controller) ? $_p->clean($datos->data->controller, '') : '';
  $action = !empty($datos->data->action) ? $_p->clean($datos->data->action, '') : '';

  // Registry
  $id_setting_country           = !empty($datos->data->id_setting_country) ? $_p->clean($datos->data->id_setting_country, 0) : '';
  $id_setting_country_language  = !empty($datos->data->id_setting_country_language) ? $_p->clean($datos->data->id_setting_country_language, 0) : '';
  $first_name                   = !empty($datos->data->first_name) ? $_p->clean($datos->data->first_name, '') : '';
  $last_name                    = !empty($datos->data->last_name) ? $_p->clean($datos->data->last_name, '') : '';
  $email                        = !empty($datos->data->email) ? $_p->clean($datos->data->email, '') : '';
  $password                     = !empty($datos->data->password) ? $_p->clean($datos->data->password, '') : '';
  $password_confirm             = !empty($datos->data->password_confirm) ? $_p->clean($datos->data->password_confirm, '') : '';
  $cell_phone                   = !empty($datos->data->cell_phone) ? $_p->clean($datos->data->cell_phone, '') : '';
  $terms_and_conditions         = !empty($datos->data->terms_and_conditions) ? $_p->clean($datos->data->terms_and_conditions, 0) : '';
  $newsletter                   = !empty($datos->data->newsletter) ? $_p->clean($datos->data->newsletter, 0) : '';

  $id_user                      = !empty($datos->data->id_user) ? $_p->clean($datos->data->id_user, 0) : '';

  // Recover Password
  $recover                      = !empty($datos->data->recove) ? $_p->clean($datos->data->recover, '') : '';

  switch ($metodo) {
    case 'GET':
      switch ($ruta) {
        case 'users':
          echo json_encode("Te doy los usuarios");
          break;
      }
      break;
    case 'POST':
      switch ($ruta) {
        case 'users':

          if ((empty($password) || empty($password_confirm)) || ($password !== $password_confirm)) {
            $data = array(
              'error' => true,
              'controller' => $controller,
              'action' => $action,
              'message' => $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'form_serv_error_password_not_equal', $session_language, true),
              'data' => '',
            );
            $tpl_main = json_encode($data);
            break;
          }
          if (!preg_match("/^(?:(?:00)?549?)?0?(?:11|[2368]\d)(?:(?=\d{0,2}15)\d{2})??\d{8}$/", $cell_phone)) {
            $data = array(
              'error' => true,
              'controller' => $controller,
              'action' => $action,
              'message' => $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'form_serv_validation_cell_phone_regexp', $session_language, true),
              'data' => '',
            );
            $tpl_main = json_encode($data);
            break;
          }
          if (empty($terms_and_conditions)) {
            $data = array(
              'error' => true,
              'controller' => $controller,
              'action' => $action,
              'message' => $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'form_serv_error_terms_and_conditions', $session_language, true),
              'data' => '',
            );
            $tpl_main = json_encode($data);
            break;
          }

          if (!preg_match("/^.*(?=.{8,12})(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).*$/", $password)) {
            $data = array(
              'error' => true,
              'controller' => $controller,
              'action' => $action,
              'message' => $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'form_error_validation_password_regexp', $session_language, true),
              'data' => '',
            );
            $tpl_main = json_encode($data);
            break;
          }


          //  VALIDATION for lenguage
          if ($session_language == 3) {
            $data = array(
              'por_first_name' => $first_name,
              'por_last_name' => $last_name,
              'por_email' => $email,
              'por_password' => $password,
              'por_id_setting_country_language' => $id_setting_country_language,
            );

            $post = Validate::factory($data)
              ->rules('por_first_name', array('not_empty' => NULL, 'max_length' => array(20), 'min_length' => array(2)))
              ->rules('por_last_name', array('not_empty' => NULL, 'max_length' => array(20), 'min_length' => array(2)))
              ->rules('por_email', array('not_empty' => NULL, 'email' => NULL, 'min_length' => array(6)))
              ->rules('por_id_setting_country_language', array('not_empty' => NULL, 'max_length' => array(3), 'min_length' => array(1), 'numeric' => NULL))
              ->rules('por_password', array('not_empty' => NULL, 'max_length' => array(12), 'min_length' => array(6), 'alpha_dash' => NULL));
          } else if ($session_language == 2) {
            $data = array(
              'esp_first_name' => $first_name,
              'esp_last_name' => $last_name,
              'esp_email' => $email,
              'esp_id_setting_country_language' => $id_setting_country_language,
              'esp_password' => $password,
            );

            $post = Validate::factory($data)
              ->rules('esp_first_name', array('not_empty' => NULL, 'max_length' => array(20), 'min_length' => array(2)))
              ->rules('esp_last_name', array('not_empty' => NULL, 'max_length' => array(20), 'min_length' => array(2)))
              ->rules('esp_email', array('not_empty' => NULL, 'email' => NULL, 'min_length' => array(6)))
              ->rules('esp_id_setting_country_language', array('not_empty' => NULL, 'max_length' => array(3), 'min_length' => array(1), 'numeric' => NULL))
              ->rules('esp_password', array('not_empty' => NULL, 'max_length' => array(12), 'min_length' => array(6), 'alpha_dash' => NULL));
          } else {
            $data = array(
              'eng_first_name' => $first_name,
              'eng_last_name' => $last_name,
              'eng_email' => $email,
              'eng_id_setting_country_language' => $id_setting_country_language,
              'eng_password' => $password,
            );

            $post = Validate::factory($data)
              ->rules('eng_first_name', array('not_empty' => NULL, 'max_length' => array(20), 'min_length' => array(2)))
              ->rules('eng_last_name', array('not_empty' => NULL, 'max_length' => array(20), 'min_length' => array(2)))
              ->rules('eng_email', array('not_empty' => NULL, 'email' => NULL, 'min_length' => array(6)))
              ->rules('eng_id_setting_country', array('not_empty' => NULL, 'max_length' => array(3), 'min_length' => array(1), 'numeric' => NULL))
              ->rules('eng_password', array('not_empty' => NULL, 'max_length' => array(12), 'min_length' => array(6), 'alpha_dash' => NULL));
          }

          // VALIDATION data
          if ($post->check()) {

            // We ask if the email exists {
            $param_email = array(
              'controller' => 'users',
              'action' => 'filter',
              'email' => $email,
              'public_key' => base64_encode(CRYPT_VAR_WEB_SERVICE),
              'personal_key' => base64_encode(PERSONAL_API_TOKEN)
            );
            $_r->setUrl($webservices);
            $_r->setMethod('GET');
            $_r->setParams($param_email);
            $response_email = $_r->getRequest();

            if (!empty($response_email)) {
              $retorno_email = json_decode($response_email);

              if (is_object($retorno_email) && $retorno_email->error == false) {
                if ($retorno_email->data['0']->email == $email || $retorno_email->data['0']->usuario == $email) {
                  $data = array(
                    'error' => true,
                    'controller' => $controller,
                    'action' => $action,
                    'message' => $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'form_serv_error_email_in_use', $session_language, true),
                    'data' => '',
                  );
                  $tpl_main = json_encode($data);
                  break;
                }
              }
            }
            // } We ask if the email exists

            // We encrypt Password
            $passwordCrypter = cpsApiEncryptPasswordSc1($password);

            // We generate Token
            $_t = new Token();
            $_t->setChars(true, true, true, false);
            $_t->setLength(25, 25);
            $activationToken = $_t->getToken();

            // We generate Activation token with user id
            $_y->setKey(CRYPT_VAR_USERS);
            $activationTokenCrypter = $_y->getEncrypt($activationToken . '|activation');

            // WE GET IP TO GEO LOACLIZE
            require_once(dirname(__FILE__) . '/../framework/_lib/ip/Class.Ip.php');
            $theIp = new Ip();
            $the_user_ip = $theIp->getIpRemoteAddr();

            // WE SAVE DATA {
            $param = array(
              'controller' => 'users',
              'action' => 'talos01',

              'id_setting_country_language' => $session_language,
              'id_setting_country' => $session_country,
              'first_name' => $first_name,
              'last_name' => $last_name,
              'email' => $email,
              'password' => $passwordCrypter,
              'cell_phone' => $cell_phone,
              'ip' => $the_user_ip,
              'newsletter' => $newsletter,
              'terms_and_conditions' => $terms_and_conditions,
              'activation_token' => $activationToken,

              'create_at' => $_f->date_decode(date('Y-m-d h:i:s'), TIME_ZONE, DATETIME_FORMAT),
              'update_at' => $_f->date_decode(date('Y-m-d h:i:s'), TIME_ZONE, DATETIME_FORMAT),
              'public_key' => base64_encode(CRYPT_VAR_WEB_SERVICE),
              'personal_key' => base64_encode(PERSONAL_API_TOKEN)
            );
            $_r->setUrl($webservices);
            $_r->setMethod('GET');
            $_r->setParams($param);
            $ret = $_r->getRequest();

            // print_r($param);
            // print_r($ret);
            // $url_final = '';
            // foreach($param as $key=> $value){
            //   $url_final .= $key.'='.$value.'&';
            // }
            // echo '<br><br>';
            // echo $webservices['URL'].'?'.$url_final;
            // exit();

            if (!empty($ret)) {
              $data = json_decode($ret);

              # If it returns an integer that is the id_users
              if (is_int($data->data) && $data->error != 'true') {
                // We ask if the users_ips exists {
                $exist_users_ips = false;
                $param_user_ip = array(
                  'controller' => 'users_ips',
                  'action' => 'filter',
                  'id_user' => $data->data,
                  'ip' => $the_user_ip,
                  'public_key' => base64_encode(CRYPT_VAR_WEB_SERVICE),
                  'personal_key' => base64_encode(PERSONAL_API_TOKEN)
                );
                $_r->setUrl($webservices);
                $_r->setMethod('GET');
                $_r->setParams($param_user_ip);
                $response_user_ip = $_r->getRequest();

                if (!empty($response_user_ip)) {
                  $retorno_user_ip = json_decode($response_user_ip);

                  if (is_object($retorno_user_ip) && $retorno_user_ip->error == false) {
                    if ($retorno_user_ip->data['0']->ip == $the_user_ip) {
                      $exist_users_ips = true;
                    }
                  }
                }
                // } We ask if the users_ips exists

                // INSERT DATA / ASSOCIATE USER DATA WITH IP {
                if ($exist_users_ips === false) {
                  $param_ip_user = array(
                    'controller' => 'users_ips',
                    'action' => 'talos01',

                    'id_user' => $data->data,
                    'name' => $first_name . ' ' . $last_name,
                    'ip' => $the_user_ip,

                    'create_at' => $_f->date_decode(date('Y-m-d h:i:s'), TIME_ZONE, DATETIME_FORMAT),
                    'update_at' => $_f->date_decode(date('Y-m-d h:i:s'), TIME_ZONE, DATETIME_FORMAT),
                    'public_key' => base64_encode(CRYPT_VAR_WEB_SERVICE),
                    'personal_key' => base64_encode(PERSONAL_API_TOKEN),
                    'status' => '1'
                  );
                  $_r->setUrl($webservices);
                  $_r->setMethod('GET');
                  $_r->setParams($param_ip_user);
                  $response_param_ip_user = $_r->getRequest();
                }
                // } INSERT DATA / ASSOCIATE USER DATA WITH IP

                # ---------------------------------------------------------------------
                # NOTIFICATION {
                # Content of the activation email for the user
                $email_email = $email;
                $email_first_name = $first_name;
                $email_last_name =  $last_name;
                $email_title = $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'email_send_registry_title', $session_language, true);
                $email_subject = $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'email_send_registry_subject', $session_language, true);
                $email_url_to_site = CONFIG_HOST_NAME_FRONTEND;
                $url_activation_code = CONFIG_HOST_NAME_FRONTEND . '_activation.php?a=a&t=' . $activationTokenCrypter;
                $newsletter = $newsletter == 1 ? 'Si' : 'No';

                $cuerpo_de_email = $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'email_send_registry_wellcome', $session_language);
                $elbody = file_get_contents('../emails/email.html');
                $elbody = str_replace('[[[brand]]]', CONFIG_NAME_SITE, $elbody);
                $elbody = str_replace('[[[title]]]', $email_title, $elbody);
                $elbody = str_replace('[[[date]]]', CONFIG_DATE, $elbody);
                $elbody = str_replace('[[[url-site]]]', $email_url_to_site, $elbody);

                $cuerpo_de_email = str_replace('[[[brand]]]', CONFIG_NAME_SITE, $cuerpo_de_email);
                $cuerpo_de_email = str_replace('[[[first_name]]]', $first_name, $cuerpo_de_email);
                $cuerpo_de_email = str_replace('[[[last_name]]]', $last_name, $cuerpo_de_email);
                $cuerpo_de_email = str_replace('[[[email]]]', $email, $cuerpo_de_email);
                $cuerpo_de_email = str_replace('[[[cell_phone]]]', $cell_phone, $cuerpo_de_email);
                $cuerpo_de_email = str_replace('[[[newsletter]]]', $newsletter, $cuerpo_de_email);
                $cuerpo_de_email = str_replace('[[[activation_url]]]', $url_activation_code, $cuerpo_de_email);

                $elbody = str_replace('[[[detail]]]', $cuerpo_de_email, $elbody);

                if (CONFIG_EN_DESARROLLO) {
                  $email_tracking = "Form Mail: " . FROM_NAME . " <" . FROM_EMAIL . "><br>";
                  $email_tracking .= "Email destinatario : " . $email . "<br>";
                  $email_tracking .= "Nombre destinatario : " . $first_name . ", " . $last_name . "<br>";
                  $email_tracking .= "Subject : " . $email_subject . "<br>";
                  $email_tracking .= "El HTML : " . "<br>";
                  $email_tracking .= $elbody . "<br>";

                  $for_name = date("dmY_His", time()) . "_" . rand(100, 200);
                  $path = dirname(__FILE__) . '/../material/_events/registry_good_' . $for_name . '.html';
                  $dump_fp = fopen($path, "w");
                  if ($dump_fp != false) {
                    fwrite($dump_fp, $email_tracking);
                    fclose($dump_fp);
                  }
                } else {
                  $sm = new SenderSmtp();
                  $sm->setPathMailHtml(PATH_MAIL_HTML);
                  $sm->setServer(SMTP_SERVER);
                  $sm->setDebug(SMTP_DEBUG);
                  $sm->setSecure(SMTP_SECURE);
                  $sm->setAuthentication(SMTP_AUTHENTICATION);
                  $sm->setPort(SMTP_PORT);
                  $sm->setUser(SMTP_USER);
                  $sm->setPassword(SMTP_PASS);
                  $sm->setEmailFromName(FROM_NAME);
                  $sm->setEmailFromEmail(FROM_EMAIL);
                  $sm->setEmailToName($email_first_name . ', ' . $email_last_name);
                  $sm->setEmailToEmail($email_email);
                  $sm->setEmailSubject($email_subject);
                  $sm->setEmailConten($elbody);
                  $sm->setSistem(CONFIG_SENDER_EMAIL);
                  $retorno = $sm->getSender();

                  # We ask if the email was sent
                  if ($retorno != '200') {
                    $for_name = date("dmY_His", time()) . "_" . rand(100, 200);
                    $path = dirname(__FILE__) . '/../material/_events/registry_bad_' . $for_name . '.html';
                    $dump_fp = fopen($path, "w");
                    if ($dump_fp != false) {
                      fwrite($dump_fp, $retorno);
                      fclose($dump_fp);
                    }

                    $data = array(
                      'error' => true,
                      'controller' => $controller,
                      'action' => $action,
                      'message' => $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'form_serv_error_smtp', $session_language, true),
                      'data' => '',
                    );
                    $tpl_main = json_encode($data);
                    break;
                  } else {
                    $for_name = date("dmY_His", time()) . "_" . rand(100, 200);
                    $path = dirname(__FILE__) . '/../material/_events/registry_good_' . $for_name . '.html';
                    $dump_fp = fopen($path, "w");
                    if ($dump_fp != false) {
                      fwrite($dump_fp, $retorno);
                      fclose($dump_fp);
                    }
                  }

                  // Notify to arministrators
                  $a_email_admin_title = $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'email_send_registry_admin_title', $session_language, true);
                  $a_email_admin_subject = $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'email_send_registry_admin_subject', $session_language, true);
                  $a_email_url_to_framework = CONFIG_HOST_NAME_BACKEND . 'index.php?controller=users&action=edit&id_user=' . $data->data . '&';

                  $a_cuerpo_de_email = $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'email_send_registry_admin_wellcome', $session_language);
                  $a_elbody = file_get_contents('../emails/email.html');
                  $a_elbody = str_replace('[[[brand]]]', CONFIG_NAME_SITE, $a_elbody);
                  $a_elbody = str_replace('[[[title]]]', $a_email_admin_title, $a_elbody);
                  $a_elbody = str_replace('[[[date]]]', CONFIG_DATE, $a_elbody);
                  $a_elbody = str_replace('[[[url-site]]]', $email_url_to_site, $a_elbody);

                  $a_cuerpo_de_email = str_replace('[[[brand]]]', CONFIG_NAME_SITE, $a_cuerpo_de_email);
                  $a_cuerpo_de_email = str_replace('[[[first_name]]]', $first_name, $a_cuerpo_de_email);
                  $a_cuerpo_de_email = str_replace('[[[last_name]]]', $last_name, $a_cuerpo_de_email);
                  $a_cuerpo_de_email = str_replace('[[[email]]]', $email, $a_cuerpo_de_email);
                  $a_cuerpo_de_email = str_replace('[[[cell_phone]]]', $cell_phone, $a_cuerpo_de_email);
                  $a_cuerpo_de_email = str_replace('[[[newsletter]]]', $newsletter, $a_cuerpo_de_email);
                  $a_cuerpo_de_email = str_replace('[[[user_detail_url]]]', $a_email_url_to_framework, $a_cuerpo_de_email);

                  $a_elbody = str_replace('[[[detail]]]', $a_cuerpo_de_email, $a_elbody);

                  # SEND notice to Administrators
                  $parameters = array(
                    'controller' => 'administrators',
                    'action' => 'filterPaged',
                    'public_key' => base64_encode(CRYPT_VAR_WEB_SERVICE),
                    'personal_key' => base64_encode(PERSONAL_API_TOKEN),
                    'private_key' => base64_encode(CRYPT_VAR_WEB_SERVICE_KEY),
                    'status' => '1'
                  );

                  $_r->setUrl($webservices);
                  $_r->setMethod('GET');
                  $_r->setParams($parameters);
                  $response = $_r->getRequest();

                  if (!empty($response)) {
                    $retorno = json_decode($response, true);

                    if (is_array($retorno) && $retorno['error'] == false) {
                      $administrators_array = $retorno['data'];

                      foreach ($administrators_array as $administrator) {
                        if ($administrator['moderator'] == '1') {
                          $a_elbody = str_replace('[[[admin_name]]]', $administrator['name'], $a_elbody);
                          $a_elbody = str_replace('[[[admin_last_name]]]', $administrator['last_name'], $a_elbody);

                          $sm = new SenderSmtp();
                          $sm->setPathMailHtml(PATH_MAIL_HTML);
                          $sm->setServer(SMTP_SERVER);
                          $sm->setDebug(SMTP_DEBUG);
                          $sm->setSecure(SMTP_SECURE);
                          $sm->setAuthentication(SMTP_AUTHENTICATION);
                          $sm->setPort(SMTP_PORT);
                          $sm->setUser(SMTP_USER);
                          $sm->setPassword(SMTP_PASS);
                          $sm->setEmailFromName(FROM_NAME);
                          $sm->setEmailFromEmail(FROM_EMAIL);
                          $sm->setEmailToName($administrator['name'] . ', ' . $administrator['last_name']);
                          $sm->setEmailToEmail($administrator['email']);
                          $sm->setEmailSubject($a_email_admin_subject);
                          $sm->setEmailConten($a_elbody);
                          $sm->setSistem(CONFIG_SENDER_EMAIL);
                          $retorno = $sm->getSender();

                          # We ask if the email was sent
                          if ($retorno != '200') {
                            $for_name = date("dmY_His", time()) . "_" . rand(100, 200);
                            $path = dirname(__FILE__) . '/../material/_events/registry_bad_email_admin_' . $for_name . '.html';
                            $dump_fp = fopen($path, "w");
                            if ($dump_fp != false) {
                              fwrite($dump_fp, $retorno);
                              fclose($dump_fp);
                            }
                            $data = array(
                              'error' => true,
                              'controller' => $controller,
                              'action' => $action,
                              'message' => $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'form_serv_error_smtp', $session_language, true),
                              'data' => '',
                            );
                            $tpl_main = json_encode($data);
                            break;
                          }
                        }
                      }
                    }
                  }
                }
                # } NOTIFICATION

                $data_return = array(
                  'id_user' => $data->data,
                  'id_setting_country_language' => $session_language,
                  'id_setting_country' => $session_country,
                  'first_name' => $first_name,
                  'last_name' => $last_name,
                  'email' => $email,
                  'password' => $passwordCrypter,
                  'cell_phone' => $cell_phone,
                  'ip' => $the_user_ip,
                  'newsletter' => $newsletter,
                  'terms_and_conditions' => $terms_and_conditions,
                  'activation_token' => $activationToken,
                  'create_at' => $_f->date_decode(date('Y-m-d h:i:s'), TIME_ZONE, DATETIME_FORMAT),
                  'update_at' => $_f->date_decode(date('Y-m-d h:i:s'), TIME_ZONE, DATETIME_FORMAT),
                );
                $data = array(
                  'error' => false,
                  'controller' => $controller,
                  'action' => $action,
                  'message' => $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'msn_registration_successful_detail', $session_language),
                  'data' => $data_return,
                );
                $tpl_main = json_encode($data);
                break;
              } else {
                $data = array(
                  'error' => false,
                  'success' => false,
                  'controller' => $controller,
                  'action' => $action,
                  'data' => $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'form_serv_error_save_user', $session_language, true)
                );
                $tpl_main = json_encode($data);
                break;
              }
            } else {
              $data = array(
                'error' => false,
                'success' => false,
                'controller' => $controller,
                'action' => $action,
                'data' => $_f->getStringOffArrayByNameLang($static_settings_copys_array, 'form_serv_error_api', $session_language, true)
              );
              $tpl_main = json_encode($data);
              break;
            }
            // } WE SAVE DATA
          } else {
            $data = array(
              'error' => false,
              'success' => false,
              'controller' => $controller,
              'action' => $action,
              'data' => $post->errors()
            );
            $tpl_main = json_encode($data);
            break;
          }

          break;
      }
      break;
    case 'PUT':
      switch ($ruta) {
        case 'users':
          echo json_encode("Actualizar un usuario");
          break;
      }
      break;
    case 'DELETE':
      switch ($ruta) {
        case 'users':
          echo json_encode("Eliminar un usuario");
          break;
      }
      break;
  }
}

header("Access-Control-Allow-Origin: *");
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Content-type: application/json; charset=utf-8');

echo $tpl_main;
exit();
