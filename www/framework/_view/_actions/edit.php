<?php
/* View: edit
 * Action: Show the edit form for a record with content
 * Return: HTML return
 * Comment: Generate a form with the content
 */
require_once(dirname(__FILE__) . '/../../_lib/token/Class.Token.php');
$_token = new Token();
$_token->setChars(true, true, true, false);
$_token->setLength(25, 25);
$_flash_token = $_token->getToken();

require_once(dirname(__FILE__) . '/../../_lib/datatype/Class.Data.Type.php');
require_once(dirname(__FILE__) . '/../../_lib/crypt/Class.Crypt.php');

$id_record_name = $resultEdit['1'];
$id_record_value = $resultEdit['0']->$id_record_name;
$html_field = '';
$theType = new DataType();
$edita_orden = false;
$varcharlink_array = array();
// print_r($table_fields['id_user']);
foreach ($this->_estructuraBbdd[$this->_database][$this->_prefix . $this->_table]['GLOBAL_data'] as $key => $value) {
    $result_valor = '';
    $default_valor = '';
    $field = $key;                                                  // Field Name
    $field_alternate_name = $table_fields[$key]['alternatename'];   // Alternative name of the field
    $field_type = $table_fields[$key]['type'];                      // Type of field
    $field_type_of = $table_fields[$key]['type_of'];                // Type of component for Datatype
    $field_list = $table_fields[$key]['showinlist'];                // It is shown in the listing
    $field_form = $table_fields[$key]['showinform'];                // It is shown in the form
    $field_primary_key = $table_fields[$key]['key'];                // Determines if it is a primary KY in the table
    $field_restrictions = $table_fields[$key]['restrictions'];      // Filter or restriction to apply for FILES and IMAGES
    $field_foreign = $table_fields[$key]['foreign'];                // Relationship with another entity
    $field_foreign_field = $table_fields[$key]['foreign_field'];    // Field of the relationship with another entity
    $field_foreign_fields = $table_fields[$key]['foreign_fields'];  // Fields to filter in another relationship
    $field_validation = $table_fields[$key]['validation'];          // Apply validation on the field (LACK)
    $field_primary_query = $table_fields[$key]['query'];            // Query to apply relationship with another table

    if ($field_primary_key != 'PRI' && $field != $this->_status && $field != 'modified') {
        if ($field_form == 'true') {
            $search_in = '';
            $default_valor_name = '';
            if (!empty($table_fields[$key]['query'])) {
                if ($field_type_of == 'multicheckbox' || $field_type_of == 'multicheckboxchild') {
                    $pre_field_primary_query = str_replace('[' . $id_record_name . ']', $resultEdit['0']->$id_record_name, $this->_rules_instructions[$field]['edit']);
                    $field_primary_query = !empty($pre_field_primary_query) ? $this->_model->getInjection($pre_field_primary_query) : 'error';
                } elseif ($field_type_of == 'seeker') {

                    $_y = new Crypt();
                    $temp_search_in = base64_encode(serialize($field_foreign_fields));
                    $_y->setKey(CRYPT_VAR_TXT);
                    $search_in = $_y->getEncrypt($temp_search_in);

                    if (!empty($resultEdit[0]->$key)) {
                        $relatin_query = $table_fields[$key]['query'] . ' where ' . $field . '=' . $resultEdit[0]->$key . ';';
                        $value_name = $this->_model->getInjection($relatin_query);
                        if (!empty($value_name[0]->name)) {
                            $default_valor_name = $value_name[0]->name;
                        } elseif (!empty($value_name[0]->first_name)) {
                            $default_valor_last_name = !empty($value_name[0]->last_name) ? ' ' . $value_name[0]->last_name : '';
                            $default_valor_name = $value_name[0]->first_name . $default_valor_last_name;
                        }
                    }
                } elseif ($field_type_of == 'seekerequal') {
                    $_y = new Crypt();
                    $temp_search_in = base64_encode(serialize($field_foreign_fields));
                    $_y->setKey(CRYPT_VAR_TXT);
                    $search_in = $_y->getEncrypt($temp_search_in);
                    if (!empty($resultEdit[0]->$key)) {
                        $where_field = str_replace('equal1_', '', $field);
                        $where_field = str_replace('equal2_', '', $where_field);
                        $where_field = str_replace('equal3_', '', $where_field);
                        $relatin_query = $table_fields[$key]['query'] . ' where ' . $where_field . '=' . $resultEdit[0]->$key . ';';
                        // print_r($relatin_query);
                        $value_name = $this->_model->getInjection($relatin_query);
                        if (!empty($value_name[0]->name)) {
                            $default_valor_name = $value_name[0]->name;
                        } elseif (!empty($value_name[0]->first_name)) {
                            $default_valor_last_name = !empty($value_name[0]->last_name) ? ' ' . $value_name[0]->last_name : '';
                            $default_valor_name = $value_name[0]->first_name . $default_valor_last_name;
                        }
                    }
                } else {
                    // echo $field_type_of . '|' . $field_primary_key . '|' . $field . '|' . $table_fields[$key]['query'] . '<br>';
                    $field_primary_query = $this->_model->getInjection($table_fields[$key]['query'] . ' where status=1 ');
                }
            } else {
                $field_primary_query = '';
            }

            if ($field_type_of == 'varchartoken' && empty($resultEdit[0]->$key)) {
                // $default_valor = 'asdsdassdasdfbdbad';
                $theType->setToken($_flash_token);
            } elseif ($field_type_of == 'slug') {
                $default_valor = $this->_f->makeSlugs($resultEdit[0]->$key);
            } else {
                $default_valor = $resultEdit[0]->$key;
            }

            $typeIn = array(
                'TYPE' => $field_type_of,
                'NAME' => $field,
                'ID' => $field,
                'SOBRIQUET' => 'CAMBIAR',
                'VALUE' => array(
                    array(
                        'VALUE'    => $default_valor,
                        'VALUE_NAME' => $default_valor_name,
                        'CHEQUEADO' => $resultEdit[0]->$key,
                        'VISIBLE' => '0'
                    )
                ),
                'FOREIGN_ENTITY' => $field_foreign,
                'VALIDATION' => $field_validation,
                'PATHHOST' => $this->_files_path_host,
                'PATHPHYSICAL' => $this->_files_path_physical,
                'TABLE' => $this->_table,
                'QUERY_PREPARED' => $field_primary_query,
                'FORM' => $this->_controller,
                'KEY' => $table_fields[$key]['field'],
                'SERACH_FIELD' => $field_foreign_field,
                'SERACH_FIELDS' => $search_in,
                'RESTRICTIONS' => $field_restrictions,
            );

            if ($field_type_of == 'file') {
                $theType->setTypeArray($typeIn);
                $html_field .= '<div class="form-group col-md-3 col-12 box_' . $field_type_of . '">' . "\r";
                $html_field .= '    <label class="control-label">' . $field_alternate_name . ':</label>' . "\r";
                $html_field .= '    <div>' . "\r";
                $html_field .= '        ' . $theType->_composer() . '' . "\r";
                $collector = $collector . $theType->getColector();
                $html_field .= '    </div>' . "\r";
                $html_field .= '</div>' . "\r";
            } else {
                $theType->setTypeArray($typeIn);
                if ($field_type_of == 'hiddendate' || $field_type_of == 'hiddentime' || $field_type_of == 'hiddendatetime') {
                    $html_field .= $theType->_composer() . "\r";
                } else if ($field_type_of == 'multicheckbox') {
                    $html_field .= '<div class="form-group col-md-3 col-12 box_' . $field_type_of . '">' . "\r";
                    $html_field .= '    <label class="control-label">' . $field_alternate_name . ': <div class="content-funtions"> <div id="check-' . $field . '" class="section-function">Seccionar</div> <div id="collapse-' . $field . '" class="collapse-function">
                                            <i class="fa fa-chevron-up"></i>
                                        </div></div></label>' . "\r";
                    $html_field .= '    <div id="overflow-' . $field . '" class="overflow-h125">' . "\r";
                    $html_field .= '        ' . $theType->_composer() . '' . "\r";

                    $a_collector = "$('#collapse-" . $field . "').on('click', function () {
                        var button = $(this).find('i');
                        button.toggleClass('fa-chevron-down').toggleClass('fa-chevron-up');
                        $('#overflow-" . $field . "').toggleClass('overflow-h125');
                    });" . "\r";
                    $b_collector = "$('#check-" . $field . "').on('click', function () {
                        var check_boxes_" . $field . " = $('.multi-" . $field . "');
                        $('.multi-" . $field . "').prop('checked', !check_boxes_" . $field . ".prop('checked'));
                    });" . "\r";

                    $collector = $collector . $theType->getColector();
                    $collector = $collector . $a_collector . $b_collector;
                    $html_field .= '    </div>' . "\r";
                    $html_field .= '</div>' . "\r";
                } else if ($field_type_of == 'text' || $field_type_of == 'richtext') {
                    $html_field .= '<div class="form-group col-md-6 col-12 box_' . $field_type_of . '">' . "\r";
                    $html_field .= '    <label class="control-label">' . $field_alternate_name . ':</label>' . "\r";
                    $html_field .= '    <div>' . "\r";
                    $html_field .= '        ' . $theType->_composer() . '' . "\r";
                    $collector = $collector . $theType->getColector();
                    $html_field .= '    </div>' . "\r";
                    $html_field .= '</div>' . "\r";
                } else if ($field_type_of == 'slug') {
                    $html_field .= '<div class="form-group col-md-6 col-12 box_' . $field_type_of . '">' . "\r";
                    $html_field .= '    <label class="control-label">' . $field_alternate_name . ':</label>' . "\r";
                    $html_field .= '    <div>' . "\r";
                    $html_field .= '        ' . $theType->_composer() . '' . "\r";
                    $collector = $collector . $theType->getColector();
                    $html_field .= '    </div>' . "\r";
                    $html_field .= '</div>' . "\r";
                } else {
                    $html_field .= '<div class="form-group col-md-3 col-12 box_' . $field_type_of . '">' . "\r";
                    $html_field .= '    <label class="control-label">' . $field_alternate_name . ':</label>' . "\r";
                    $html_field .= '    <div>' . "\r";
                    $html_field .= '        ' . $theType->_composer() . '' . "\r";
                    $collector = $collector . $theType->getColector();
                    $html_field .= '    </div>' . "\r";
                    $html_field .= '</div>' . "\r";
                }
            }
        }
    } elseif ($field == 'modified') {
        if ($field_form == 'true') {
            $field_primary_query = '';
            if ($field_type_of == 'slug') {
                $default_valor = $this->_f->makeSlugs($resultEdit[0]->$key);
            } else {
                $default_valor = '';
            }
            $typeIn = array(
                'TYPE' => $field_type_of,
                'NAME' => $field,
                'ID' => $field,
                'SOBRIQUET' => 'CAMBIAR',
                'VALUE' => array(
                    array(
                        'VALUE'    => $default_valor,
                        'VALUE_NAME' => $default_valor_name,
                        'CHEQUEADO' => $resultEdit[0]->$key,
                        'VISIBLE' => '0'
                    )
                ),
                'FOREIGN_ENTITY' => $field_foreign,
                'VALIDATION' => $field_validation,
                'PATHHOST' => $this->_files_path_host,
                'PATHPHYSICAL' => $this->_files_path_physical,
                'TABLE' => $this->_table,
                'QUERY_PREPARED' => $field_primary_query,
                'FORM' => $this->_controller,
                'KEY' => $table_fields[$key]['field'],
                'SERACH_FIELD' => $field_foreign_field,
                'SERACH_FIELDS' => $search_in,
                'RESTRICTIONS' => $field_restrictions,
            );

            if ($field_type_of == 'file') {
                //
            } else {
                $theType->setTypeArray($typeIn);
                if ($field_type_of == 'hiddendate' || $field_type_of == 'hiddentime' || $field_type_of == 'hiddendatetime') {
                    $html_field .= $theType->_composer() . "\r";
                }
                // else{
                //     $html_field .= '<div class="form-group box_'.$field_type_of.'">'."\r";
                //     $html_field .= '    <label class="control-label">'.$field_alternate_name.':</label>'."\r";
                //     $html_field .= '    <div class="col-sm---9">'."\r";
                //     $html_field .= '        '.$theType->_composer().''."\r";
                //     $collector = $collector . $theType->getColector();
                //     $html_field .= '    </div>'."\r";
                //     $html_field .= '</div>'."\r";
                //     $html_field .= '<div class="hr-line-dashed"></div>'."\r";
                // }
            }
        }
    }
}
$tpl_script = '<script>
function validar(){
    d = document.' . $this->_controller . ';
    error = \'\';
    error += completo(d.name,"NOMBRE");
    if(error!=\'\'){ alert("Por favor complete los campos faltantes:\n"+error); }else{ d.submit(); }
}
</script>';


$html_main = '';
$html_main .= $tpl_script;
$html_main .= '<div CLASS="row">';
$html_main .= ' <div class="col-lg-12">';
$html_main .= '  <div class="ibox form">';
$html_main .= '   <form action="index.php" class="form-horizontal" method="post" onSubmit="return validar(this);" name="' . $this->_controller . '" id="' . $this->_controller . '" enctype="multipart/form-data">';
$html_main .= '    <input type="hidden" name="controller" value="' . $this->_controller . '" />';
$html_main .= '    <input type="hidden" name="action" value="talos02" />';
$html_main .= '    <input type="hidden" name="pager_page" value="' . $this->_pager_page . '" />';
$html_main .= '    <input type="hidden" name="' . $id_record_name . '" value="' . $id_record_value . '" />';
$html_main .= '    <input type="hidden" name="csrf_token" value="' . $csrf_token . '" />';

$html_main .= '    <div class="ibox-title">';
$html_main .= '     <h5>' . $this->_m->getMessageEntites('view_form', 'data') . '</h5>';
$html_main .= '     <div class="html5buttons">';
$html_main .= '      <div class="dt-buttons btn-group">' . $html_header . '</div>';
$html_main .= '     </div>';
$html_main .= '    </div>';
# FORM {	
$html_main .= '    <div class="ibox-content">';
$html_main .= '     ' . $html_field;
$html_main .= '    </div>';
# } FORM
$html_main .= '    <div class="ibox-footer">';
$html_main .= '     <div class="col-sm-6 text-right">';
$html_main .= '      <input type="button" value="' . $this->_m->getMessageEntites('view_form', 'cancel') . '" CLASS="btn btn-white" onClick="location.href=\'' . $urlListedEntities . '\'">';
$html_main .= '     </div>';
$html_main .= '     <div class="col-sm-6">';
$html_main .= '      <input type="submit" value="' . $this->_m->getMessageEntites('view_form', 'save') . '" CLASS="btn btn-primary"> ';
$html_main .= '     </div>';
$html_main .= '    </div>';

$html_main .= '   </form>';
$html_main .= '  </div>';
$html_main .= ' </div>';
$html_main .= '</div>';

# OUPUT Theme & Tepmplate
$common_header_tags = '
        <meta CHARSET="utf-8" />
        <meta HTTP-EQUIV="X-UA-Compatible" CONTENT="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <title>' . TEMPLATE_NAME_TITLE . '</title>
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <meta name="author" content="David Gustavo Fernandez - fernandezdg@gmail.com" />
        <meta http-equiv="Pragma" content="no-cache" />
        <meta name="language" content="Spanish" />
        <meta http-equiv="content-language" content="es" />
        <meta http-equiv="expires" content="1" />
        <meta content="index,follow" name="robots" />
       
        <!-- Apple -->
        <meta name="apple-mobile-web-app-status-bar-style" content="black"/>
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-touch-fullscreen" content="yes">

        <!-- Favicon -->
        <link rel="shortcut icon" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon.ico" />
        <link rel="apple-touch-icon" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon.ico" />

        <!-- Icon -->
        <link rel="apple-touch-icon" sizes="57x57" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-57x57.png" />
        <link rel="apple-touch-icon" sizes="60x60" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-60x60.png" />
        <link rel="apple-touch-icon" sizes="72x72" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-72x72.png" />
        <link rel="apple-touch-icon" sizes="76x76" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-76x76.png" />
        <link rel="apple-touch-icon" sizes="114x114" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-114x114.png" />
        <link rel="apple-touch-icon" sizes="120x120" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-120x120.png" />
        <link rel="apple-touch-icon" sizes="144x144" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-144x144.png" />
        <link rel="apple-touch-icon" sizes="152x152" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-152x152.png" />
        <link rel="apple-touch-icon" sizes="180x180" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-180x180.png" />
        <link rel="fluid-icon" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/apple-icon-180x180.png" title="SMVC" />
        <link rel="icon" type="image/png" sizes="16x16" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon-16x16.png" />
        <link rel="icon" type="image/png" sizes="32x32" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon-32x32.png" />
        <link rel="icon" type="image/png" sizes="96x96" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/favicon-96x96.png" />
        <link rel="icon" type="image/png" sizes="192x192"  href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/android-icon-192x192.png" />
        <link rel="manifest" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/manifest.json" />
        <meta name="msapplication-TileColor" CONTENT="#ffffff" />
        <meta name="msapplication-TileImage" CONTENT="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/icon/ms-icon-144x144.png" />
        <meta name="theme-color" CONTENT="#ffffff" />

        <!-- Bootstrap Core CSS -->
        <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/bootstrap/css/bootstrap.css" />
        <!-- MetisMenu CSS -->
        <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/metisMenu/metisMenu.min.css" />
        <!-- Custom CSS -->
        <link rel="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/css/sb-admin-2.css" />
        <!-- Custom Fonts -->
        <link REL="stylesheet" type="text/css" href="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/font-awesome/css/font-awesome.min.css" />
        <!--[if lt IE 9]>
            <script src="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/3.7.0/html5shiv.js"></script>
            <script src="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/1.4.2/respond.min.js"></script>
        <![endif]-->
';

# Instance template
$temp = new Templates();

# Skin
$temp->setSkinPath(FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/');

# Files
$temp->setTemplate('_Forms.xml');

# Instance DOMDocument, DOMXPath
$temp->setIni();

# Content  ($path, $index, $data)
# Menu
$temp->setData('/html/body/div/nav/div/ul', 0, $html_menu);
// # Main Wellcome
$temp->setData('/html/body/div/div/div/div/h2', 0, $admin_wellcome);
// # Main Breadcrumbs
$temp->setData('/html/body/div/div/div/div/ol', 0, $html_breadcrumbs);
// # Data Profile
$temp->setData('/html/body/div/div/div/div/ul', 0, $html_profile);
// # Main data
$temp->setData('/html/body/div/div/div', 1, $html_main);
// # Footer
$temp->setData('/html/body/div/div/div/div/div/footer', 0, $html_footer);

# Set common metatags & files
$temp->setChangeAttribute('/html', array('xml:lang', 'LANG'), array('xml:lang' => 'es', 'LANG' => 'es'));
$temp->setData('/html/head', 0, $common_header_tags);

# jQuery
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/jquery/jquery.min.js'));
# Bootstrap Core JavaScript
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/bootstrap/js/bootstrap.min.js'));
# slimScroll
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/slimscroll-1.3.6/jquery.slimscroll.js'));
# Metis Menu Plugin JavaScript
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/vendor/metisMenu/metisMenu.min.js'));
# Custom Theme JavaScript
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/sb-admin-2.js'));

### JS
# CKEditor
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/ckeditor/ckeditor.js'));
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/ckeditor/config.js'));
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/ckeditor/adapters/jquery.js'));
$ckeditor_script = '
    CKEDITOR.disableAutoInline = true;
    CKEDITOR.config.entities = false;
    CKEDITOR.config.entities_greek = false;
    // CKEDITOR.config.format_tags = "p;h1;h2;h3;h4;h5;h6;pre;address;div";

    CKEDITOR.config.toolbarGroups = [
        { name: "clipboard",   groups: [ "clipboard", "undo" ] },
        // { name: "editing",     groups: [ "find", "selection", "spellchecker" ] },
        { name: "links" },
        { name: "insert" },
        // { name: "forms" },
        { name: "tools" },
        { name: "document",    groups: [ "mode", "document", "doctools" ] },
        // { name: "others" },
        "/",
        { name: "basicstyles", groups: [ "basicstyles", "cleanup" ] },
        { name: "paragraph",   groups: [ "list", "indent", "blocks", "align" ] },
        { name: "styles",   groups: [ "format" ] },
        { name: "colors" },
        // { name: "about" },
    ];

    CKEDITOR.config.removeButtons = "Subscript,Superscript,Save,NewPage,Preview,Templates,Print,Flash,Smiley,Iframe,Maximize,BGColor";
    CKEDITOR.config.removePlugins = "stylescombo,font";
    CKEDITOR.config.format_tags = "p;h1;h2;h3;h4;h5;h6;pre;address;div";
    CKEDITOR.config.colorButton_backStyle = { element: \'tr\', styles: { \'background-color\': \'#(color)\' }};

';
$temp->addChild("body", 0, "script", $ckeditor_script);

# Seeker Typehead
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/autocomplete/jquery.autocomplete.js'));

// $temp->addFile("body",0,"script",array('type'=>'text/javascript', 'src'=>CONFIG_HOST_NAME_BACKEND.FOLDER_THEME.TEMPLATE_SKIN_BACKEND.'/js/ckeditor/new/ckeditor.js'));

# Magnific Popup core JS file
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/magnific-popup/dist/jquery.magnific-popup.js'));
# Colorpicker
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/colorpicker/colorpicker.js'));
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/colorpicker/eye.js'));
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/colorpicker/utils.js'));
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/steps/jquery.steps.min.js'));
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/steps/jquery.validate.min.js'));
# Calendar
$temp->addFile("body", 0, "script", array('type' => 'text/javascript', 'src' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/calendar/jquery.datetimepicker.full.js'));

### CSS
# Magnific Popup core CSS file
$temp->addFile("head", 0, "link", array('rel' => 'stylesheet', 'type' => 'text/css', 'href' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/magnific-popup/dist/magnific-popup.css'));
# Colorpicker
$temp->addFile("head", 0, "link", array('rel' => 'stylesheet', 'type' => 'text/css', 'href' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/colorpicker/colorpicker.css'));
# Calendar
$temp->addFile("head", 0, "link", array('rel' => 'stylesheet', 'type' => 'text/css', 'href' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/calendar/jquery.datetimepicker.min.css'));
# Seeker Typehead
$temp->addFile("head", 0, "link", array('rel' => 'stylesheet', 'type' => 'text/css', 'href' => CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/js/typehead/jquery.typeahead.css'));

# Scripts
$temp->addChild("body", 0, "script", $collector);

echo $temp->getTemplate();
