<?php
/* View: import
 * Action: Create the upload form
 * Return: array() return
 * Comment: Create the upload form to send the data to the talosImport driver
 */
// HARCODEO, We gonna use another controller!
// $referenced_controller = 'star';

require_once(dirname(__FILE__) . '/../../../../_lib/token/Class.Token.php');
$_token = new Token();
$_token->setChars(true, true, true, false);
$_token->setLength(25, 25);
$_flash_token = $_token->getToken();

require_once(dirname(__FILE__) . '/../../../../_lib/datatype/Class.Data.Type.php');

$html_field = '';
$collector = '';
$theType = new DataType();
$theType->setToken($_flash_token);

$collector = '
$(document).ready(function(){
    // EVAL BUTTONS
    function eventHandler(event, selector) {
        event.stopPropagation();
        event.preventDefault();
        if (event.type === "touchend") selector.off("click");
    }
    
    $(".batch-database-backup").on("touchend click", function(event) {
        eventHandler(event, $(this));
        console.log("Ok");

        $("#pocess").html("");
        $.ajax({
            url: "' . CONFIG_HOST_NAME_BACKEND . 'index.php?controller=start&action=batchBackupDatabase",
            type: "GET",
            dataType : "json",
            processData: false, 
            contentType: false, 

            xhr: function () {
            var xhr = new XMLHttpRequest();
            xhr.addEventListener("progress", function (e) {
                var new_response = xhr.responseText.substring(xhr.responseText.lastIndexOf("{"));
                var result;
                try 
                {
                    result = JSON.parse(new_response);                         
                    if(result.error != "true")
                    {
                        console.log("Error: false " + " Mensaje: " + result.message + " Progess:" + result.progress);
                        $("#pocess").append(result.progress + ": " + result.message + "<br>");
                        $("html, body").scrollTop($(document).height());
                    }
                    else
                    {
                        //Funcionalidas en este caso   
                        console.log("Error: true " + " Mensaje: " + result.message + " Progess:" + result.progress);
                        $("#pocess").append(result.progress + ": " + result.message + "<br>");
                        $("html, body").scrollTop($(document).height());
                    }
                }
                catch (Exception)
                {
                    console.log(Exception);
                    //Funcionalidad en este caso
                };
            }, false);

            xhr.addEventListener("load", function (evt) {
                //Funcionalidad en este caso, aca ya termino de hacerlo todo
                console.log("Finished");

            }, false);

            xhr.addEventListener("error", function (evt) {
                console.log(evt); 
            }, false);

            return xhr;
            },
            beforeSend: function () {
                //Funcionalidad en este caso, antes de empezar con la peticion ajax
                console.log("Pre init");
            },
        }); 

    });
});
';

$html_main = '';
$html_main .= '<div CLASS="row">';
$html_main .= ' <div class="col-lg-12">';
$html_main .= '  <div class="ibox float-e-margins">';
$html_main .= '      <div class="ibox-title">';
$html_main .= '          <h5>' . $this->_m->getMessageEntites('database_backup', 'backup') . '</h5>';
$html_main .= '          <div class="html5buttons">';
$html_main .= '              <div class="dt-buttons btn-group">' . $html_header . '</div>';
$html_main .= '          </div>';
$html_main .= '      </div>';
# FORM {  
$html_main .= '      <div class="ibox-content">
                        <div class="row">

                            <div class="col-lg-8">
                                <div class="panel panel-info">
                                    <div class="panel-heading">
                                        <h5 class="panel-title"><i class="fa fa-list" aria-hidden="true"></i> Generación de Backup de base de datos</h5>
                                    </div>
                                    <div class="panel-body" id="pocess">
                                        <p>Para iniciar iniciar la rutina que genera el backup haga clic en el siguiente boton:</p>
                                        <button class="btn btn-danger btn-sm batch-database-backup"><i class="fa fa-refresh" aria-hidden="true"></i> Iniciar Backup</button>
                                    </div>';
// $html_main .= '                     <div class="panel-footer" style="text-align: right">
//                                         <a href="index.php?controller=cars&amp;action=listed&amp;pager_page=0&amp;" class="btn btn-primary btn-xs"><i class="fa fa-list" aria-hidden="true"></i> Listado</a>
//                                     </div>';
$html_main .= '                 </div>
                            </div>

                        </div>
                    </div>
';
# } FORM
$html_main .= '  </div>';
$html_main .= ' </div>';
$html_main .= '</div>';


// # OUPUT Theme & Tepmplate
// $common_header_tags = '
//   <meta CHARSET="utf-8" />
//   <meta HTTP-EQUIV="X-UA-Compatible" CONTENT="IE=edge" />
//   <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
//   <title>' . TEMPLATE_NAME_TITLE . '</title>
//   <meta name="description" content="" />
//   <meta name="keywords" content="" />
//   <meta name="author" content="David Gustavo Fernandez - fernandezdg@gmail.com" />
//   <meta http-equiv="Pragma" content="no-cache" />
//   <meta name="language" content="Spanish" />
//   <meta http-equiv="content-language" content="es" />
//   <meta http-equiv="expires" content="1" />
//   <meta content="index,follow" name="robots" />
  
//   <!-- Apple -->
//   <meta name="apple-mobile-web-app-status-bar-style" content="black"/>
//   <meta name="mobile-web-app-capable" content="yes">
//   <meta name="apple-touch-fullscreen" content="yes">

//   <!-- Favicon -->
//   <link rel="shortcut icon" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon.ico" />
//   <link rel="apple-touch-icon" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon.ico" />

//   <!-- Icon -->
//   <link rel="apple-touch-icon" sizes="57x57" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-57x57.png" />
//   <link rel="apple-touch-icon" sizes="60x60" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-60x60.png" />
//   <link rel="apple-touch-icon" sizes="72x72" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-72x72.png" />
//   <link rel="apple-touch-icon" sizes="76x76" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-76x76.png" />
//   <link rel="apple-touch-icon" sizes="114x114" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-114x114.png" />
//   <link rel="apple-touch-icon" sizes="120x120" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-120x120.png" />
//   <link rel="apple-touch-icon" sizes="144x144" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-144x144.png" />
//   <link rel="apple-touch-icon" sizes="152x152" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-152x152.png" />
//   <link rel="apple-touch-icon" sizes="180x180" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-180x180.png" />
//   <link rel="fluid-icon" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-180x180.png" title="SMVC" />
//   <link rel="icon" type="image/png" sizes="16x16" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon-16x16.png" />
//   <link rel="icon" type="image/png" sizes="32x32" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon-32x32.png" />
//   <link rel="icon" type="image/png" sizes="96x96" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon-96x96.png" />
//   <link rel="icon" type="image/png" sizes="192x192"  href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/android-icon-192x192.png" />
//   <link rel="manifest" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/manifest.json" />
//   <meta name="msapplication-TileColor" CONTENT="#ffffff" />
//   <meta name="msapplication-TileImage" CONTENT="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/ms-icon-144x144.png" />
//   <meta name="theme-color" CONTENT="#ffffff" />

//   <!-- Bootstrap Core CSS -->
//   <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/bootstrap/css/bootstrap.css" />
//   <!-- MetisMenu CSS -->
//   <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/metisMenu/metisMenu.min.css" />
//   <!-- Custom CSS -->
//   <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/css/sb-admin-2.css" />
//   <!-- Custom Fonts -->
//   <link REL="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/font-awesome/css/font-awesome.min.css" />
//   <!--[if lt IE 9]>
//       <script src="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/3.7.0/html5shiv.js"></script>
//       <script src="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/1.4.2/respond.min.js"></script>
//   <![endif]-->
//   <!-- Calendar -->
//   <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/calendar/jquery.datetimepicker.min.css">
//   <!-- Steps -->
//   <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/css/custom.css">
//   <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/css/steps.css">
// ';

// # Instance template
// $temp = new Templates();

// # Skin
// $temp->setSkinPath(FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/');

// # Files
// $temp->setTemplate('_Forms.xml');

// # Instance DOMDocument, DOMXPath
// $temp->setIni();

// # Content  ($path, $index, $data)
// # Title
// //$temp->setData('/html/head/title', 0, TEMPLATE_NAME_TITLE);
// # User
// $temp->setData('/html/body/div/div/div/nav/ul', 0, $html_profile);
// # Menu
// $temp->setData('/html/body/div/nav/div/ul', 0, $html_menu);
// # Main
// $temp->setData('/html/body/div/div/div/div/h2', 0, $admin_wellcome);
// $temp->setData('/html/body/div/div/div/div/ol', 0, $html_breadcrumbs);
// $temp->setData('/html/body/div/div/div/nav/div', 0, $html_global_buttons);
// // $temp->setData('/html/body/div/div/div/nav/div/a', 1, $this->_m->getMessageEntites('global','see_api'));
// $temp->setData('/html/body/div/div/div', 2, $html_main);
// # Footer
// $temp->setData('/html/body/div/div/div/div/div/footer', 0, $html_footer);

// # Set common metatags & files
// $temp->setChangeAttribute('/html', array('xml:lang', 'LANG'), array('xml:lang' => 'es', 'LANG' => 'es'));
// $temp->setData('/html/head', 0, $common_header_tags);

// # Set Js
// # jQuery
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/jquery/jquery.min.js'));
// # Bootstrap Core JavaScript
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/bootstrap/js/bootstrap.min.js'));
// # slimScroll
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/slimscroll-1.3.6/jquery.slimscroll.js'));
// # Metis Menu Plugin JavaScript
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/metisMenu/metisMenu.min.js'));
// # Custom Theme JavaScript
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/sb-admin-2.js'));
// # Magnific Popup core JS file
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/magnific-popup/dist/jquery.magnific-popup.js'));
// # Colorpicker
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/colorpicker/colorpicker.js'));
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/colorpicker/eye.js'));
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/colorpicker/utils.js'));
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/steps/jquery.steps.min.js'));
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/steps/jquery.validate.min.js'));
// # Calendar
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/calendar/jquery.datetimepicker.full.js'));
// # Functions
// $temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/functions.js'));

// ### CSS
// # Magnific Popup core CSS file
// $temp->addFile("head", 0, "link", array('rel' => 'stylesheet', 'type' => 'text/css', 'href' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/magnific-popup/dist/magnific-popup.css'));
// # Colorpicker
// $temp->addFile("head", 0, "link", array('rel' => 'stylesheet', 'type' => 'text/css', 'href' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/colorpicker/colorpicker.css'));
// # Calendar
// $temp->addFile("head", 0, "link", array('rel' => 'stylesheet', 'type' => 'text/css', 'href' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/calendar/jquery.datetimepicker.min.css'));

// # Scripts
// $temp->addChild("body", 0, "script", $collector);

// echo $temp->getTemplate();
