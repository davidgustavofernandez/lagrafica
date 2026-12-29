<?php

/**
 * Configuration, Global Settings
 * 
 * Configuration configure, set all the variables and constants necessary for the Framework.
 * @author David Fernandez <fernandezdg@gmail.com>
 * @version 1.01 (10/05/2010 - 25/06/2012)
 * @package {SMVC} Simple Model View Controller
 */
/**
 *   class,
 * @subpackage Configuration
 * 
 * @example:
 * $c = new Configuration();
 */
class Configuration
{
    /**
     * __construct function
     * @see __construct()
     * Note: Constructor sets up
     */
    public function __construct()
    {
        $this->setConfigTimeZone();
        $this->setConfigIniSet();
        $this->setConfigConstants();
        $this->setRelateConstants();
        //$this->setConfigFacebookAPI();
    }
    /**
     * __destruct function
     * @see __destruct()
     * Note: Destroyer, erases the object
     */
    public function __destruct()
    {
        //unset($this); // deprecate
    }
    /**
     * setConfigTimeZone function
     * @uses date_default_timezone_set(), Function
     * Note: Set time use.
     */
    public function setConfigTimeZone()
    {
        date_default_timezone_set('UTC');
        date_default_timezone_set("America/Asuncion");
        setlocale(LC_ALL, "es_ES");
        /**
         * TIME_UTC constant
         * Note: timezone
         */
        define("TIME_UTC", "UTC");
        /**
         * TIME_ZONE constant
         * Note: timezone
         */
        define("TIME_ZONE", "America/Asuncion");
        /**
         * TIME_ZONE_OFFSET constant
         * Note: Time Zone offset
         */
        define("TIME_ZONE_OFFSET", "-03:00");
        /**
         * W3C_DATETIME_FORMAT constant
         * Note: Time format See http://www.w3.org/TR/NOTE-datetime
         */
        define("W3C_DATETIME_FORMAT", "Y-m-d\TH:i:s");
        /**
         * DATETIME_FORMAT constant
         * Note: Time format
         */
        define("DATETIME_FORMAT", "Y-m-d H:i:s");
        /**
         * DATE_FORMAT constant
         * Note: Date format
         */
        define("DATE_FORMAT", "Y-m-d");
        /**
         * TIME_FORMAT constant
         * Note: Date format
         */
        define("TIME_FORMAT", "H:i:s");
    }
    /**
     * setConfigIniSet function
     * @uses ini_set(), Function
     * Note: I set Global variables. If allowed to use ini_set ()
     */
    public function setConfigIniSet()
    {
        /**
         * @uses error_repoting, mixed Parameters
         * Note: Error setting - E_ALL shows all the errors ^ E_NOTICE minus the news (optional)
         */
        ini_set("error_repoting", E_ALL ^ E_NOTICE);
        /**
         * @uses max_execution_time, mixed, Parameters
         * Note: Maximum execution time of a script.
         */
        ini_set("max_execution_time", 60 * 10);
        /**
         * @uses max_input_time, mixed, Parameters
         * Note: Maximum time in inputs.
         */
        ini_set("max_input_time", "600");
        /**
         * @uses log_errors, mixed, Parameters
         * Note: 0 disables the error reporting file
         */
        #ini_set("log_errors", 1);
        /**
         * @uses error_log, mixed, Parameters
         * Note: path to the file where you save the errors // respect the \\ (backslashes)
         */
        #ini_set("error_log", "\\errorlog\\error.txt");
        /**
         * @uses post_max_size, mixed, Parameters
         * Note: Defines the maximum weight that will be accepted by POST.
         */
        ini_set("post_max_size", "100M");
        /**
         * @uses upload_max_filesize, mixed, Parameters
         * Note: Define the weight that will be accepted for uploads.
         */
        ini_set("upload_max_filesize", "100M");
        /**
         * @uses memory_limit, mixed, Parameters
         * Note: Defines the available memory space on the server.
         */
        ini_set("memory_limit", "-1");
        /**
         * @uses display_errors, mixed, Parameters
         * Note: Determines if it shows errors on screen or not, at 0 it does not show errors
         */
        #ini_set("display_errors", 0);
        /**
         * @uses display_startup_errors, mixed, Parameters
         * Note: It determines if it shows errors when starting PHP or not, in 0 it does not show the errors
         */
        #ini_set("display_startup_errors", 0);
        /**
         * @uses log_errors_max_len, mixed, Parameters
         * Note: Determines the weight of the error log in 0 does not have maximum file weight errors.txt
         */
        #ini_set("log_errors_max_len", 0);
        /**
         * @uses ignore_repeated_errors, mixed, Parameters
         * Note: in 1 does not show repeated errors only one
         */
        #ini_set("ignore_repeated_errors", 0);
        /**
         * @uses track_errors, mixed, Parameters
         * Note: in 1 active error track
         */
        #ini_set("track_errors", 1);
        /**
         * OAUTH_GOOGLE_CLIENT_ID constant
         */
        define("OAUTH_GOOGLE_CLIENT_ID", "");
        /**
         * OAUTH_GOOGLE_SECRET constant
         */
        define("OAUTH_GOOGLE_SECRET", "");
    }
    /**
     * setConfigConstants function
     * @uses define(), Function
     * Note: Constant setting for all the Framework, URLs, paths, date, hours, encrypt, Database, mail etc.
     */
    public function setConfigConstants()
    {
        /**
         * CONFIG_NAME_SITE constant
         * Note: Display name of the Framework
         */
        define("CONFIG_NAME_SITE", "Agencia La Gráfica");
        /**
         * CONFIG_HOST constant
         * Note: Actual site HOST
         */
        define('CONFIG_HOST', $_SERVER['HTTP_HOST']);
        /**
         * CONFIG_SITE_HOST constant
         * Note: URL domain HTTP_HOST
         */
        if (isset($_SERVER['HTTPS'])) {
            define('CONFIG_SITE_HOST', "https://" . $_SERVER['HTTP_HOST'] . "/");
        } else {
            define('CONFIG_SITE_HOST', "http://" . $_SERVER['HTTP_HOST'] . "/");
        }
        /**
         * CONFIG_SITE_HOST constant
         * Note: URL full of site HTTP_HOST + PHP_SELF
         */
        if (isset($_SERVER['HTTPS'])) {
            define('CONFIG_REAL_URL', "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['PHP_SELF'] . "");
        } else {
            define('CONFIG_REAL_URL', "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['PHP_SELF'] . "");
        }
        /**
         * CONFIG_EN_DESARROLLO constant
         * Note: Determines if you are in development environments or not STAGING / PRODUCTION
         */
        define('CONFIG_EN_DESARROLLO', ($_SERVER['HTTP_HOST'] == 'localhost' ? true : false));
        /**
         * CONFIG_EN_TESTING constant
         * Note: Determine if you are in a STAGING development environment
         */
        define('CONFIG_EN_TESTING', ($_SERVER['HTTP_HOST'] == 'developersba.com' ? true : false));
        /**
         * CONFIG_PREFIX_NAME_CONSTANTS constant
         * Note: Prefix name for constants / project variables
         */
        define("CONFIG_PREFIX_NAME_CONSTANTS", "AGENCIALAGRAFICA");
        /**
         * CONFIG_SESION_ESPIRE_TIME constant
         * Note: Time to expire SESSION
         */
        define("CONFIG_SESION_ESPIRE_TIME", 108 * 60); //180 * 60

        /**
         * CONFIG_SESION_NAME_BACKEND constant
         * Note: Name of SESSION Back-end
         */
        define("CONFIG_SESION_NAME_BACK", CONFIG_PREFIX_NAME_CONSTANTS . "Back");
        /**
         * CONFIG_SESION_NAME_FRONT constant
         * Note: Name of SESSION fornt-end
         */
        define("CONFIG_SESION_NAME_FRONT", CONFIG_PREFIX_NAME_CONSTANTS . "Front");
        /**
         * CONFIG_SESION_NAME_ADMIN constant
         * Note: Nombre de SESSION
         */
        define("CONFIG_SESION_NAME_ADMIN", CONFIG_PREFIX_NAME_CONSTANTS . "Admin");
        /**
         * CONFIG_SESION_NAME_ADMINISTRADOR constant
         * Note: Name of SESSION Administrator panel
         */
        define("CONFIG_SESION_NAME_ADMINISTRADOR", CONFIG_PREFIX_NAME_CONSTANTS . "Administrador");
        /**
         * CONFIG_SESION_FLAG constant
         * Note: key x 20 characters
         */
        define("CONFIG_SESION_FLAG", "Qbk5955zRDb4Gatushzc");
        /**
         * CONFIG_SESION_NAME_BACK constant
         * Note: key x 100 characters
         */
        define("CONFIG_SESION_KEY_BACK", getenv("ALG_SESION_KEY_BACK"));
        /**
         * CONFIG_SESION_NAME constant
         * Note: key Back-end x 100 characters
         */
        define("CONFIG_SESION_KEY_FRONT", getenv("ALG_SESION_KEY_FRONT"));
        /**
         * CONFIG_SESION_NAME constant
         * Note: key Admin x 100 characters
         */
        define("CONFIG_SESION_KEY_ADMIN", getenv("ALG_SESION_KEY_ADMIN"));
        /**
         * CONFIG_SESION_NAME constant
         * Note: key Administrator x 100 characters
         */
        define("CONFIG_SESION_KEY_ADMINISTRADOR", getenv("ALG_SESION_KEY_ADMINISTRADOR"));
        /**
         * CONFIG_DATE constant
         * Note: System date
         */
        define("CONFIG_DATE", date('F j, Y, H:i:s a'));
        /**
         * CONFIG_DATE_FRONT constant
         * Note: System date
         */
        define("CONFIG_DATE_FRONT", date(DATETIME_FORMAT));
        /**
         * CONFIG_REFERER constant
         * Note: Determine if we have HTTP_REFERER
         */
        define('CONFIG_REFERER', (isset($_SERVER['HTTP_REFERER']) ? true : false));
        /**
         * FOLDER_CONTROLLER constant
         * Note: Controllers folder
         */
        define("FOLDER_CONTROLLER", '_controller/');
        /**
         * FOLDER_MODEL constant
         * Note: Models folder
         */
        define('FOLDER_MODEL', '_model/');
        /**
         * FOLDER_VIEW, constant
         * Note: Views Folder
         */
        define('FOLDER_VIEW', '_view/');
        /**
         * FOLDER_LIB, constant
         * Note: Class library folder
         */
        define('FOLDER_LIB', '_lib/');
        /**
         * FOLDER_THEME, constant
         * Note: Templates folder
         */
        define('FOLDER_THEME', 'themes/skin/');
        /**
         * TEMPLATE_SKIN_FRONT, constant
         * Note: Skin folder and Front tpls
         */
        define('TEMPLATE_SKIN_FRONT', 'agencialagrafica');
        /**
         * TEMPLATE_SKIN_FRONT_ENTERPRISE, constant
         * Note: Skin folder and Front tpls enterprise
         */
        define('TEMPLATE_SKIN_FRONT_ENTERPRISE', 'agencialagrafica');
        /**
         * TEMPLATE_SKIN_BACKEND, constant
         * Note: Skin folder and Front tpls Backend
         */
        define('TEMPLATE_SKIN_BACKEND', 'agencialagrafica');
        /**
         * TEMPLATE_NAME_TITLE, constant
         * Note: HTML title
         */
        define('TEMPLATE_NAME_TITLE', CONFIG_NAME_SITE);
        /**
         * FILES_NAMES_SECURE, constant
         * Note: Upload of files. This variable indicates whether it is used in the file's ratural name or changed to a secure one.
         */
        define('FILES_NAMES_SECURE', true);
        /**
         * FILES_QUALITY, constant
         * Note: Indicates for the images that support compression what is the compression to apply to copies and new formats
         */
        define('FILES_QUALITY', 100);
        /**
         * CRYPT_VAR, constant
         * Note: It is the key that will be used in Crypt class x 250 characters
         */
        define('CRYPT_VAR', getenv("ALG_CRYPT_VAR"));
        /**
         * CRYPT_VAR_TXT, constant
         * Note: Setting of string to be encrypted to be used on different sides as forms x 2500 characters
         */
        define('CRYPT_VAR_TXT', getenv("ALG_CRYPT_VAR_TXT"));
        /**
         * CRYPT_VAR_USERS, constant
         * Note: It is the key that will be used in Crypt class of users x 2500 characters
         */
        define('CRYPT_VAR_USERS', getenv("ALG_CRYPT_VAR_USERS"));
        $secureCryptMasterPassword = getenv("ALG_SECURE_CRYPT_MASTER_PASSWORD");
        define('ALG_SECURE_CRYPT_MASTER_PASSWORD', is_string($secureCryptMasterPassword) ? $secureCryptMasterPassword : '');
        /**
         * CRYPT_VAR_WEB_SERVICE, constant
         * Note: It is the key that will be used to consume Sensitive data from web services x25 characters
         */
        define('CRYPT_VAR_WEB_SERVICE', getenv("ALG_CRYPT_VAR_WEB_SERVICE"));
        /**
         * CRYPT_VAR_WEB_SERVICE_KEY, constant
         * Note: It is the key that will be used to consume Administrators sensitive data from WS x50 characters
         */
        define('CRYPT_VAR_WEB_SERVICE_KEY', getenv("ALG_CRYPT_VAR_WEB_SERVICE_KEY"));
        /**
         * COOKIE_ID, constant
         * Note: It is the id for COOKIE x30 Numbers
         */
        define('COOKIE_ID', '606852494347647068527436793853');
        /**
         * COOKIE_CRYPT_VAR, constant
         * Note: It is the key that will be used in Crypt class COOKIE x 2500 characters
         */
        define('COOKIE_CRYPT_VAR', getenv("ALG_COOKIE_CRYPT_VAR"));
        /**
         * CRYPT_VAR_GA, constant
         * Note: It is the key that will be used in Crypt class to propagate varibles with Google Oauth of users x 2500 characters
         */
        define('CRYPT_VAR_GA', getenv("ALG_CRYPT_VAR_GA"));
        /**
         * COOKIE_EXPIRE, constant
         * Note: Indicates whether the cookie expires or not
         */
        define('COOKIE_EXPIRE', false);
        /**
         * COOKIE_PATH, constant
         * Note: Path of cookie
         */
        define('COOKIE_PATH', '/');
        /**
         * COOKIE_NAME, constant
         * Note: It is the Name for COOKIE
         */
        define('COOKIE_NAME', 'AGENCIALAGRAFICA');
        /**
         * COOKIE_SECURE, constant
         * Note: Indicates if the Cookie is SECURE
         */
        define('COOKIE_SECURE', false);
        /**
         * API_KEY, constant
         * Note: It is the key that will be used to consume Sensitive data from API x25 characters
         */
        define("API_KEY", getenv("ALG_API_KEY"));
        /**
         * PERSONAL_API_TOKEN, constant
         * Note: It is the personal key that will be used to consume the API
         */
        define("PERSONAL_API_TOKEN", getenv("ALG_PERSONAL_API_TOKEN"));
        /**
         * DATABASE_SCAFFOLDING, constant, 
         * Note: It is the flag that indicates that the structure must be treated taking into account the COMMENTS of the rows of the tables
         */
        define('DATABASE_SCAFFOLDING', true);
        /**
         * PURGE_STRUCTURE_DATABASE, constant, 
         * Note: It is the flag that indicates that you have to purge the physical structure of the Database (_lib/database/structure/data.inc).
         */
        define('PURGE_STRUCTURE_DATABASE', true);
    }
    /**
     * setRelateConstants function
     * @uses CONFIG_EN_DESARROLLO, CONFIG_EN_TESTING, Constant
     * @uses define(), Function
     * Note: Setting of URLs, paths, Database, email etc. ACCORDING TO THREE ENVIRONMENTS: LOCAL / STAGING / PRODUCTION
     */
    public function setRelateConstants()
    {
        /**
         * Note: Compare if it is on own or end servers
         */
        if (CONFIG_EN_DESARROLLO) { // STAGING / INTERNAL development environment (local)
            // die("LOCAL missing configuration");
            /**
             * CONFIG_SESION_PATH_FOLDER constant
             * Note: Path to SESSIONS
             */
            define("CONFIG_SESION_PATH_FOLDER", '/proyectos/lagrafica.com/lagrafica/www/tmp_sess');
            /**
             * CONFIG_ADD_PATH constant
             * Note: Additional path of the root to the framework
             */
            define('CONFIG_ADD_PATH', 'proyectos/agencialagrafica/agencialagrafica.com/www/');
            /**
             * CONFIG_ADD_PATH constant
             * Note: Path of framework
             */
            define('CONFIG_ADD_PATH_BACK', 'framework/');
            /**
             * CONFIG_HOST_NAME_FRONTEND constant
             * Note: If have REQUEST slug chage the CONFIG_HOST_NAME_FRONTEND
             */
            define('CONFIG_HOST_NAME_FRONTEND', CONFIG_SITE_HOST . CONFIG_ADD_PATH);
            /**
             * CONFIG_HOST_NAME_BACKEND constant
             * Note: Url Back End
             */
            define('CONFIG_HOST_NAME_BACKEND', CONFIG_SITE_HOST . CONFIG_ADD_PATH . CONFIG_ADD_PATH_BACK);
            /**
             * CONFIG_URL_FRIENDLY constant
             * Note: Implement URL friendly
             */
            define('CONFIG_URL_FRIENDLY', true);
            /**
             * CONFIG_FRONT_PATH constant
             * Note: Fron path if you have it
             */
            define('CONFIG_FRONT_PATH', '');
            /**
             * CONFIG_DATABASE_VERSION constant
             * Note: Determine if you use MySQL (deprecate) or MySQLi
             */
            define('CONFIG_DATABASE_VERSION', 'Mysqli');
            /**
             * CONFIG_DB_PREFIX constant
             * Note: Prefix of the database
             */
            define('CONFIG_DB_PREFIX', 'alg_');
            /**
             * CONFIG_DB_HOST constant
             * Note: Host of the connection to the Database
             */
            define('CONFIG_DB_HOST', 'localhost');
            /**
             * CONFIG_DB_NAME constant
             * Note: Name of the Database
             */
            define('CONFIG_DB_NAME', 'alg_agencialagrafica');
            /**
             * CONFIG_DB_USER constant
             * Note: User of the Database
             */
            define('CONFIG_DB_USER', 'root');
            /**
             * CONFIG_DB_PASS constant
             * Note: Password of the Database
             */
            define("CONFIG_DB_PASS", getenv("ALG_DB_PASSWORD"));
            /**
             * CONFIG_DB_PORT constant
             * Note: Port of the Database
             */
            define('CONFIG_DB_PORT', '3306');
            /**
             * CONFIG_TRIGGER constant
             * Note: Generates the injection log to the database, XML format
             */
            define('CONFIG_TRIGGER', false);
            /**
             * CONFIG_TRIGGER_PURGE constant
             * Note:Indicates whether to reset the injection log or add content
             */
            define('CONFIG_TRIGGER_PUGE', false);
            /**
             * CONFIG_TRIGGER_VARS constant
             * Note: Indicates whether the variables contained in $ _GET, $ _POST, $ _SESSION, $ _COOKIES are included
             * Note: WARNING!! TRUE is only for DEBUG does not allow INSERT
             */
            define('CONFIG_TRIGGER_VARS', false);
            /**
             * CONFIG_URL_WEBSERVICES constant
             * Note: Path for services
             */
            define('CONFIG_URL_WEBSERVICES', CONFIG_HOST_NAME_FRONTEND . 'api/webservices.php');
            /**
             * CONFIG_SENDER_EMAIL constant
             * Note: Determines if SMTP is going to be implemented for the sending of emails. (SMTP, SMTP_GMAIL, mail)
             */
            define('CONFIG_SENDER_EMAIL', 'SMTP');
            /**
             * PATH_MAIL_HTML constant
             * Note: Folder of the webmail
             */
            define("PATH_MAIL_HTML", '/');
            /**
             * SMTP_DEBUG constant
             * Note: Allow debug mode to see messages of things that are happening
             */
            define("SMTP_DEBUG", 0);
            /**
             * SMTP_AUTHENTICATION constant
             * Note: If SMTP uses authentication
             */
            define("SMTP_AUTHENTICATION", true);
            /**
             * SMTP_SECURE constant
             * Note: 
             */
            define("SMTP_SECURE", 'ssl');
            /**
             * SMTP_SERVER constant
             * Note: Host Server
             */
            define("SMTP_SERVER", '');
            /**
             * SMTP_PORT constant
             * Note: Port SMTP
             */
            define("SMTP_PORT", 465);
            /**
             * SMTP_USER constant
             * Note: User SMTP
             */
            define("SMTP_USER", getenv("ALG_SMTP_USER"));
            /**
             * SMTP_PASS constant
             * Note: Password SMTP
             */
            define("SMTP_PASS", getenv("ALG_SMTP_PASSWORD"));
            /**
             * SMTP_WORD_WRAP constant
             * Note: Number o Word Wrap
             */
            define("SMTP_WORD_WRAP", 50);
            /**
             * FROM_EMAIL constant
             * Note: Email SMTP
             */
            define("FROM_EMAIL", '');
            /**
             * FROM_NAME constant
             * Note: Name of user
             */
            define("FROM_NAME", 'Información - Agencia La Gráfica');
            /**
             * CONFIG_TRACKING constant
             * Note: Implement user tracking
             */
            define('CONFIG_TRACKING', false);
            /**
             * header function
             * Note: Activate to force the use of UTF8.
             */
            header('Content-Type: text/html; charset=utf-8');
        } else if (CONFIG_EN_TESTING) { // STAGING / EXTERNAL client testing environment
            die("STAGING / EXTERNAL missing configuration");
            /**
             * CONFIG_SESION_PATH_FOLDER constant
             * Note: Path to SESSIONS
             */
            define("CONFIG_SESION_PATH_FOLDER", '/tmp_sess');
            /**
             * CONFIG_ADD_PATH constant
             * Note: Additional path of the root to the framework
             */
            define('CONFIG_ADD_PATH', '');
            /**
             * CONFIG_ADD_PATH constant
             * Note: Path of framework
             */
            define('CONFIG_ADD_PATH_BACK', 'framework/');
            /**
             * CONFIG_HOST_NAME_FRONTEND constant
             * Note: If have REQUEST slug chage the CONFIG_HOST_NAME_FRONTEND
             */
            define('CONFIG_HOST_NAME_FRONTEND', CONFIG_SITE_HOST . CONFIG_ADD_PATH);
            /**
             * CONFIG_HOST_NAME_BACKEND constant
             * Note: Url Back End
             */
            define('CONFIG_HOST_NAME_BACKEND', CONFIG_SITE_HOST . CONFIG_ADD_PATH . CONFIG_ADD_PATH_BACK);
            /**
             * CONFIG_URL_FRIENDLY constant
             * Note: Implement URL friendly
             */
            define('CONFIG_URL_FRIENDLY', true);
            /**
             * CONFIG_FRONT_PATH constant
             * Note: Fron path if you have it
             */
            define('CONFIG_FRONT_PATH', '');
            /**
             * CONFIG_DATABASE_VERSION constant
             * Note: Determine if you use MySQL (deprecate) or MySQLi
             */
            define('CONFIG_DATABASE_VERSION', 'Mysqli');
            /**
             * CONFIG_DB_PREFIX constant
             * Note: Prefix of the database
             */
            define('CONFIG_DB_PREFIX', 'alg_');
            /**
             * CONFIG_DB_HOST constant
             * Note: Host of the connection to the Database
             */
            define('CONFIG_DB_HOST', 'localhost');
            /**
             * CONFIG_DB_NAME constant
             * Note: Name of the Database
             */
            define('CONFIG_DB_NAME', 'alg_agencialagrafica');
            /**
             * CONFIG_DB_USER constant
             * Note: User of the Database
             */
            define('CONFIG_DB_USER', '');
            /**
             * CONFIG_DB_PASS constant
             * Note: Password of the Database
             */
            define("CONFIG_DB_PASS", getenv("ALG_DB_PASSWORD"));
            /**
             * CONFIG_DB_PORT constant
             * Note: Port of the Database
             */
            define('CONFIG_DB_PORT', '3306');
            /**
             * CONFIG_TRIGGER constant
             * Note: Generates the injection log to the database, XML format
             */
            define('CONFIG_TRIGGER', false);
            /**
             * CONFIG_TRIGGER_PURGE constant
             * Note:Indicates whether to reset the injection log or add content
             */
            define('CONFIG_TRIGGER_PUGE', false);
            /**
             * CONFIG_TRIGGER_VARS constant
             * Note: Indicates whether the variables contained in $ _GET, $ _POST, $ _SESSION, $ _COOKIES are included
             * Note: WARNING!! TRUE is only for DEBUG does not allow INSERT
             */
            define('CONFIG_TRIGGER_VARS', false);
            /**
             * CONFIG_URL_WEBSERVICES constant
             * Note: Path for services
             */
            define('CONFIG_URL_WEBSERVICES', CONFIG_HOST_NAME_FRONTEND . 'api/webservices.php');
            /**
             * CONFIG_SENDER_EMAIL constant
             * Note: Determines if SMTP is going to be implemented for the sending of emails. (SMTP, SMTP_GMAIL, mail)
             */
            define('CONFIG_SENDER_EMAIL', 'SMTP');
            /**
             * PATH_MAIL_HTML constant
             * Note: Folder of the webmail
             */
            define("PATH_MAIL_HTML", '/');
            /**
             * SMTP_DEBUG constant
             * Note: Allow debug mode to see messages of things that are happening
             */
            define("SMTP_DEBUG", 0);
            /**
             * SMTP_AUTHENTICATION constant
             * Note: If SMTP uses authentication
             */
            define("SMTP_AUTHENTICATION", true);
            /**
             * SMTP_SECURE constant
             * Note: 
             */
            define("SMTP_SECURE", 'ssl');
            /**
             * SMTP_SERVER constant
             * Note: Host Server
             */
            define("SMTP_SERVER", '');
            /**
             * SMTP_PORT constant
             * Note: Port SMTP
             */
            define("SMTP_PORT", 465);
            /**
             * SMTP_USER constant
             * Note: User SMTP
             */
            define("SMTP_USER", getenv("ALG_SMTP_USER"));
            /**
             * SMTP_PASS constant
             * Note: Password SMTP
             */
            define("SMTP_PASS", getenv("ALG_SMTP_PASSWORD"));
            /**
             * SMTP_WORD_WRAP constant
             * Note: Number o Word Wrap
             */
            define("SMTP_WORD_WRAP", 50);
            /**
             * FROM_EMAIL constant
             * Note: Email SMTP
             */
            define("FROM_EMAIL", '');
            /**
             * FROM_NAME constant
             * Note: Name of user
             */
            define("FROM_NAME", 'Información - ' . CONFIG_NAME_SITE);
            /**
             * CONFIG_TRACKING constant
             * Note: Implement user tracking
             */
            define('CONFIG_TRACKING', false);
            /**
             * header function
             * Note: Activate to force the use of UTF8.
             */
            header('Content-Type: text/html; charset=utf-8');
        } else { // PRODUCION / ONLINE Entorno final
            // die('Missing production constants');
            /**
             * CONFIG_SESION_PATH_FOLDER constant
             * Note: Path to SESSIONS
             */
            define("CONFIG_SESION_PATH_FOLDER", '/agencialagrafica.com/html/tmp_sess');
            /**
             * CONFIG_ADD_PATH constant
             * Note: Additional path of the root to the framework
             */
            define('CONFIG_ADD_PATH', '');
            /**
             * CONFIG_ADD_PATH constant
             * Note: Path of framework
             */
            define('CONFIG_ADD_PATH_BACK', 'framework/');
            /**
             * CONFIG_HOST_NAME_FRONTEND constant
             * Note: If have REQUEST slug chage the CONFIG_HOST_NAME_FRONTEND
             */
            define('CONFIG_HOST_NAME_FRONTEND', CONFIG_SITE_HOST . CONFIG_ADD_PATH);
            /**
             * CONFIG_HOST_NAME_BACKEND constant
             * Note: Url Back End
             */
            define('CONFIG_HOST_NAME_BACKEND', CONFIG_SITE_HOST . CONFIG_ADD_PATH . CONFIG_ADD_PATH_BACK);
            /**
             * CONFIG_URL_FRIENDLY constant
             * Note: Implement URL friendly
             */
            define('CONFIG_URL_FRIENDLY', true);
            /**
             * CONFIG_FRONT_PATH constant
             * Note: Fron path if you have it
             */
            define('CONFIG_FRONT_PATH', '');
            /**
             * CONFIG_DATABASE_VERSION constant
             * Note: Determine if you use MySQL (deprecate) or MySQLi
             */
            define('CONFIG_DATABASE_VERSION', 'Mysqli');
            /**
             * CONFIG_DB_PREFIX constant
             * Note: Prefix of the database
             */
            define('CONFIG_DB_PREFIX', 'alg_');
            /**
             * CONFIG_DB_HOST constant
             * Note: Host of the connection to the Database
             */
            define('CONFIG_DB_HOST', 'localhost');
            /**
             * CONFIG_DB_NAME constant
             * Note: Name of the Database
             */
            define('CONFIG_DB_NAME', 'alg_agencialagrafica');
            /**
             * CONFIG_DB_USER constant
             * Note: User of the Database
             */
            define('CONFIG_DB_USER', 'alg_agencialagrafica');
            /**
             * CONFIG_DB_PASS constant
             * Note: Password of the Database
             */
            define("CONFIG_DB_PASS", getenv("ALG_DB_PASSWORD"));
            /**
             * CONFIG_DB_PORT constant
             * Note: Port of the Database
             */
            define('CONFIG_DB_PORT', '3306');
            /**
             * CONFIG_TRIGGER constant
             * Note: Generates the injection log to the database, XML format
             */
            define('CONFIG_TRIGGER', false);
            /**
             * CONFIG_TRIGGER_PURGE constant
             * Note:Indicates whether to reset the injection log or add content
             */
            define('CONFIG_TRIGGER_PUGE', false);
            /**
             * CONFIG_TRIGGER_VARS constant
             * Note: Indicates whether the variables contained in $ _GET, $ _POST, $ _SESSION, $ _COOKIES are included
             * Note: WARNING!! TRUE is only for DEBUG does not allow INSERT
             */
            define('CONFIG_TRIGGER_VARS', false);
            /**
             * CONFIG_URL_WEBSERVICES constant
             * Note: Path for services
             */
            define('CONFIG_URL_WEBSERVICES', CONFIG_HOST_NAME_FRONTEND . 'api/webservices.php');
            /**
             * CONFIG_SENDER_EMAIL constant
             * Note: Determines if SMTP is going to be implemented for the sending of emails. (SMTP, SMTP_GMAIL, mail)
             */
            define('CONFIG_SENDER_EMAIL', 'SMTP');
            /**
             * PATH_MAIL_HTML constant
             * Note: Folder of the webmail
             */
            define("PATH_MAIL_HTML", '/');
            /**
             * SMTP_DEBUG constant
             * Note: Allow debug mode to see messages of things that are happening
             */
            define("SMTP_DEBUG", 0);
            /**
             * SMTP_AUTHENTICATION constant
             * Note: If SMTP uses authentication
             */
            define("SMTP_AUTHENTICATION", true);
            /**
             * SMTP_SECURE constant
             * Note: 
             */
            define("SMTP_SECURE", 'ssl');
            /**
             * SMTP_SERVER constant
             * Note: Host Server
             */
            define("SMTP_SERVER", 'a2plcpnl0114.prod.iad2.secureserver.net');
            /**
             * SMTP_PORT constant
             * Note: Port SMTP
             */
            define("SMTP_PORT", 465);
            /**
             * SMTP_USER constant
             * Note: User SMTP
             */
            define("SMTP_USER", getenv("ALG_SMTP_USER"));
            /**
             * SMTP_PASS constant
             * Note: Password SMTP
             */
            define("SMTP_PASS", getenv("ALG_SMTP_PASSWORD"));
            /**
             * SMTP_WORD_WRAP constant
             * Note: Number o Word Wrap
             */
            define("SMTP_WORD_WRAP", 50);
            /**
             * FROM_EMAIL constant
             * Note: Email SMTP
             */
            define("FROM_EMAIL", 'respondemos@agencialagrafica.com');
            /**
             * FROM_NAME constant
             * Note: Name of user
             */
            define("FROM_NAME", 'Contacto - Agencia La Gráfica');
            /**
             * CONFIG_TRACKING constant
             * Note: Implement user tracking
             */
            define('CONFIG_TRACKING', false);
            /**
             * header function
             * Note: Activate to force the use of UTF8.
             */
            header('Content-Type: text/html; charset=utf-8');
        }
    }
    /**
     * getExtensionsAvailable function
     * @uses , Function
     * Note: List of supported file extensions to upload and download into the system
     */
    public function getExtensionsAvailable()
    {
        $extensions = array(".ico", ".mp4", ".webm", ".flv", ".f4v", ".avi", ".mov", ".mpeg", ".mpeg4", ".mkv", ".m4v", ".jpg", ".jpeg", ".gif", ".png", ".svg", ".txt", ".pdf", ".doc", ".ppt", ".xls", ".xlsx", ".csv", ".pptx", ".docx", ".zip", ".rar", ".sql", ".html", ".webp");
        return $extensions;
    }
    /**
     * setExeptionsControllers function
     * @uses , Function
     * Note: Setting Exceptions for controllers. If you add the name of a controller you will have to generate a custom VIEWER AND MODEL CONTROLLER from the TPL_Controller.php, TPL_Model.php, TPL_View.php
     */
    public function setExceptions()
    {
        $exceptions = array('settingsController', 'startController', 'loginController', 'sectionsController', 'tasksController', 'importsController');
        return $exceptions;
    }
    /**
     * setRestrictControllers function
     * @uses , Function
     * Note: I set restrictions on access to controllers, restriction for webservices
     */
    public function setRestrictControllers()
    {
        $exceptions = array('administratorsController', 'administrators_permissionsController', 'administrators_permissions_relationsController', 'startController', 'loginController', 'usersController');
        return $exceptions;
    }
    /**
     * setExeptionsControllersApi function
     * @uses , Function
     * Note: Setting Exceptions for controllers. If you add the name of a controller you will have to generate a custom VIEWER AND MODEL CONTROLLER from the TPL_Controller.php, TPL_Model.php, TPL_View.php
     */
    public function setExceptionsApi()
    {
        $exceptions = array('startController', 'loginController');
        return $exceptions;
    }
    /**
     * setRestrictControllersApi function
     * @uses , Function
     * Note: I set restrictions on access to controllers, restriction for webservices
     */
    public function setRestrictControllersApi()
    {
        $exceptions = array('administratorsController', 'administrators_permissionsController', 'administrators_permissions_relationsController', 'startController', 'loginController');
        return $exceptions;
    }
}
