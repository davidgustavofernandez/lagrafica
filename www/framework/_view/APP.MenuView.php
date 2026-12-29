<?php
$data_admin = $this->_data_admin;
$data_admin_permissions = $this->_data_admin_permissions;
$csrf_token = $this->_controller === 'login' ? '' : htmlspecialchars($this->_ses->getCsrfToken(), ENT_QUOTES, 'UTF-8');
$csrf_post_form = function ($parameters, $class, $title = '', $content = '', $confirm = '', $buttonStyle = '') use ($csrf_token) {
  $parameters['csrf_token'] = $csrf_token;
  $submitScript = '';

  if ($confirm !== '') {
    $submitScript .= 'if (!confirm(' . json_encode($confirm, JSON_HEX_APOS | JSON_HEX_QUOT) . ')) { return false; }';
  }

  $submitScript .= 'var form=document.createElement("form");form.method="post";form.action="index.php";';
  foreach ($parameters as $name => $value) {
    $submitScript .= 'var input=document.createElement("input");input.type="hidden";input.name=' . json_encode((string) $name) . ';input.value=' . json_encode((string) $value) . ';form.appendChild(input);';
  }
  $submitScript .= 'document.body.appendChild(form);form.submit();return false;';

  $styleAttribute = $buttonStyle === '' ? '' : ' style="' . htmlspecialchars($buttonStyle, ENT_QUOTES, 'UTF-8') . '"';
  return ' <button type="button" class="csrf-post-action ' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '" onclick="' . htmlspecialchars($submitScript, ENT_QUOTES, 'UTF-8') . '"' . $styleAttribute . '>' . $content . '</button>';
};

# Main menu {
$html_menu = '';
if ($this->_controller != 'login') {
  # Framework logo
  $html_menu .= '<li CLASS="nav-header">' . "\r";
  $html_menu .= '  <div CLASS="dropdown profile-element">' . "\r";
  $html_menu .= '      <span><a href="index.php"><img SRC="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/logo_menu_vertical.svg" ALT="' . CONFIG_NAME_SITE . '" border="0" /></a></span>' . "\r";
  $html_menu .= '  </div>' . "\r";
  $html_menu .= '  <div CLASS="logo-element">' . "\r";
  $html_menu .= '      <a href="index.php"><img SRC="' . CONFIG_HOST_NAME_BACKEND . FOLDER_THEME . TEMPLATE_SKIN_BACKEND . '/images/logo_menu_vertical_min.svg" ALT="' . CONFIG_NAME_SITE . '" border="0" /></a>' . "\r";
  $html_menu .= '  </div>' . "\r";
  $html_menu .= '</li>' . "\r";

  # MENU
  $path_menu = dirname(__FILE__) . '/menu.inc';
  if (function_exists('file_get_contents') && file_exists($path_menu)) {
    $menuarray = unserialize(file_get_contents($path_menu));
  } else {
    $menuarray = array();
  }

  $menu_array = array();
  $menu_array_dependencies = array();

  # Sections
  if ($this->_controller == 'start' && $this->_action == 'index') {
    $html_menu .= '<li class="active nav-dashoard">' . "\r";
  } else {
    $html_menu .= '<li>' . "\r";
  }
  $html_menu .= '<a HREF="index.php">' . $this->_m->getMessageEntites('view_left_nav', 'dashboard') . '</a></li>' . "\r";

  if (!empty($menuarray)) {

    $return_html_open = '';
    $return_html_middle = '';
    $return_html_close = '';

    foreach ($menuarray as $keys => $values) {
      if (in_array($keys, $data_admin_permissions)) {
        $active_section = $this->_controller == $keys ? 'in' : '';
        if ($return_html_open == false) {
          $return_html_open .= '<ul CLASS="nav ' . $active_section . '">' . "\r";
        }
        if (!empty($values['sons'])) {
          $temp_arr = array();
          foreach ($values['sons'] as $kk => $vv) {
            $temp_arr[] = $kk;
          }
          if ($this->_controller == $keys || in_array($this->_controller, $temp_arr)) {
            $return_html_middle .= '  <li class="active">';
          } else {
            $return_html_middle .= '  <li>';
          }
        } else {
          if ($this->_controller == $keys) {
            $return_html_middle .= '  <li class="active">';
          } else {
            $return_html_middle .= '  <li>';
          }
        }
        $return_html_middle .= '     <a HREF="#" title="' . $values['alias'] . '"><i class="fa fa-circle-o"></i><span class="nav-label">' . $values['alias'] . '</span><span class="fa arrow"></span></a>' . "\r";
        $return_html_middle .= '     <ul CLASS="nav nav-second-level collapse">' . "\r";
        if ($this->_controller == $keys) {
          $return_html_middle .= '        <li class="active" >';
        } else {
          $return_html_middle .= '        <li>';
        }
        $return_html_middle .= '              <a HREF="index.php?controller=' . $keys . '&amp;action=listed"><i class="fa fa-list" aria-hidden="true"></i> Listado</a>' . "\r";

        // echo $keys . '|' . $values['alias'] . "\n";
        if (!empty($values['sons'])) {
          foreach ($values['sons'] as $key => $value) {
            if (in_array($key, $data_admin_permissions)) {
              // echo '-' . $key . '|' . $value['alias'] . "\n";
              if ($this->_controller == $key) {
                $return_html_middle .= '        <li class="active">';
              } else {
                $return_html_middle .= '        <li>';
              }

              if (!empty($value['sons'])) {
                $return_html_middle .= '     <a HREF="#" title="' . $value['alias'] . '"><i class="fa fa-circle-o"></i><span class="nav-label">' . $value['alias'] . '</span><span class="fa arrow"></span></a>' . "\r";
                $return_html_middle .= '     <ul CLASS="nav nav-third-level collapse">' . "\r";
                if ($this->_controller == $keys) {
                  $return_html_middle .= '        <li class="active" >';
                } else {
                  $return_html_middle .= '        <li>';
                }
                $return_html_middle .= '              <a HREF="index.php?controller=' . $key . '&amp;action=listed"><i class="fa fa-list" aria-hidden="true"></i> Listado</a></li>' . "\r";

                foreach ($value['sons'] as $k => $v) {
                  if (in_array($k, $data_admin_permissions)) {
                    // echo '--' . $k . '|' . $v['alias'] . "\n";
                    if ($this->_controller == $k) {
                      $return_html_middle .= '        <li class="active">';
                    } else {
                      $return_html_middle .= '        <li>';
                    }
                    $return_html_middle .= '            <a HREF="index.php?controller=' . $k . '&amp;action=listed"><i class="fa fa-circle-o"></i> ' . $v['alias'] . '</a></li>' . "\r";
                    $return_html_middle .= '          </li>' . "\r";
                  }
                }
                $return_html_middle .= '          </li>' . "\r";
                $return_html_middle .= '    </ul>' . "\r";
              } else {
                $return_html_middle .= '              <a HREF="index.php?controller=' . $key . '&amp;action=listed"><i class="fa fa-circle-o"></i> ' . $value['alias'] . '</a></li>' . "\r";
              }
              $return_html_middle .= '          </li>' . "\r";
            }
          }
        }


        $return_html_middle .= '          </li>' . "\r";
        $return_html_middle .= '    </ul>' . "\r";
        $return_html_middle .= '  </li>' . "\r";
      }
    }
    $return_html_close .= '</ul>' . "\r";
    $html_menu .= $return_html_open . $return_html_middle . $return_html_close;
  }
} else {
  $html_menu .= '' . "\r";
}

# User profile & Framework data {
if (!empty($data_admin['name'])) {
  $admin_id = !empty($data_admin['id_administrator']) ? $data_admin['id_administrator'] : '';
  $admin_name = !empty($data_admin['name']) ? $data_admin['name'] : '';
  $admin_lastname = !empty($data_admin['last_name']) ? $data_admin['last_name'] : '';
  $admin_email = !empty($data_admin['email']) ? $data_admin['email'] : '';
  //$admin_rol = !empty($data_admin['id_administrator_rol']) ? $data_admin['id_administrator_rol'] : '';
  $admin_file = !empty($data_admin['file']) ? $data_admin['file'] : '';
  $admin_file_url = !empty($data_admin['file']) ? '../material/administrators/thumb/' . $admin_file : FOLDER_THEME . 'skin/' . TEMPLATE_SKIN_BACKEND . '/images/Usuario.jpg';
  $admin_moderator = !empty($data_admin['moderator']) ? $data_admin['moderator'] : '';
  $admin_api_token = !empty($data_admin['api_token']) ? $data_admin['api_token'] : '';
  $admin_access_api = !empty($data_admin['access_api']) ? $data_admin['access_api'] : '';
  $cache_expire = session_cache_expire();

  # Welcome message
  if ($this->_controller == 'start') {
    if ($this->_action == 'index') {
      $admin_wellcome = '<a CLASS="navbar-minimalize minimalize-styl-2 btn btn-primary " HREF="#"><i CLASS="fa fa-bars"></i></a>' . $this->_m->getMessageEntites('global', 'wellcome') . ' <span class="text-navy">' . $admin_name . '</span>';
    } else {

      $admin_wellcome = !empty($table_name) ? ucfirst(str_replace('_', ' ', mb_strtolower($table_name, 'UTF-8'))) : '';
    }
  } else {
    $admin_wellcome = !empty($table_name) ? ucfirst(str_replace('_', ' ', mb_strtolower($table_name, 'UTF-8'))) : '';
  }

  $admin_name_lastname = $admin_name . ' <strong>' . $admin_lastname . '</strong>';
  $html_profile = '';
  $html_profile .= '<li>' . "\r";
  $html_profile .= ' <span CLASS="m-r-sm welcome-message">' . $admin_name . ' <strong>' . $admin_lastname . '</strong>' . '</span>' . "\r";
  $html_profile .= '</li>' . "\r";
  $html_profile .= '<!-- dropdown-user { -->' . "\r";
  $html_profile .= '<li class="dropdown">' . "\r";
  $html_profile .= '     <a class="dropdown-toggle user-data" data-toggle="dropdown" href="#">' . "\r";
  $html_profile .= '         <img SRC="' . $admin_file_url . '" CLASS="img-circle" ALT="' . $admin_name . '" width="48" />' . "\r";
  $html_profile .= '         <i class="fa fa-caret-down"></i>' . "\r";
  $html_profile .= '     </a>' . "\r";
  $html_profile .= '     <ul class="dropdown-menu dropdown-user">' . "\r";
  $html_profile .= '         <li>' . "\r";
  $html_profile .= '             <a href="index.php?controller=administrators&amp;action=edit&amp;id_administrator=' . $admin_id . '">' . $this->_m->getMessageEntites('view_profile_nav', 'profile') . '</a>' . "\r";
  $html_profile .= '             <li class="divider"></li>' . "\r";

  if ($this->_controller != 'login') {
    if ($this->_data_admin['moderator'] == 1) {
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <a href="' . CONFIG_HOST_NAME_BACKEND . '_lib/trigger/trigger_sql.xml"><i class="fa fa-gear fa-fw"></i> trigger</a>' . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <a href="_lib/ztester/" target="_blank"><i class="fa fa-gear fa-fw"></i> ztester</a>' . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <a href="index.php?controller=start&action=errorsList&" target="_blank"><i class="fa fa-gear fa-fw"></i> Errors Logs</a>' . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <a href="index.php?controller=start&action=backupsList&" target="_blank"><i class="fa fa-gear fa-fw"></i> Data Base Backups</a>' . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <a href="index.php?controller=start&action=eventsList&" target="_blank"><i class="fa fa-gear fa-fw"></i> Events Logs</a>' . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <a href="index.php?controller=start&amp;action=seccionesfull">' . $this->_m->getMessageEntites('view_profile_nav', 'full_sections') . '</a>' . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= $csrf_post_form(array('controller' => 'settings', 'action' => 'reloadDatabase'), 'btn btn-link', '', $this->_m->getMessageEntites('view_profile_nav', 'reload_database')) . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <a href="index.php?controller=settings&amp;action=dataSettings">' . $this->_m->getMessageEntites('view_profile_nav', 'data_settings') . '</a>' . "\r";
      $html_profile .= '     </li>' . "\r";

      $html_profile .= '     <li class="divider"></li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <div class="area">' . $this->_m->getMessageEntites('view_profile_nav', 'initial_memory') . ' <span class="pull-right text-muted small">' . $this->_f->convertSize(CONFIG_MEMO_INI) . '</span></div>' . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <div class="area">' . $this->_m->getMessageEntites('view_profile_nav', 'used_memory') . ' <span class="pull-right text-muted small">' . $this->_f->convertSize(memory_get_usage(true)) . '</span></div>' . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <div class="area">' . $this->_m->getMessageEntites('view_profile_nav', 'processed_in') . ' <span class="pull-right text-muted small">' . round(($this->_f->convertMicrotime(microtime()) - $this->_f->convertMicrotime(CONFIG_TIME_INI)), 2) . ' segs.</span></div>' . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li>' . "\r";
      $html_profile .= '         <div class="area">' . $this->_m->getMessageEntites('view_profile_nav', 'cache_expire') . ' <span class="pull-right text-muted small">' . $cache_expire . ' Min.</span></div>' . "\r";
      $html_profile .= '     </li>' . "\r";
      $html_profile .= '     <li class="divider"></li>' . "\r";
    }
  }
  $html_profile .= '     <li>' . "\r";
  $html_profile .= '         <a href="index.php?controller=login&amp;action=distroy"><i class="fa fa-sign-out fa-fw"></i> Logout</a>' . "\r";
  $html_profile .= '     </li>' . "\r";

  $html_profile .= ' </ul>' . "\r";
  $html_profile .= '</li>' . "\r";
  $html_profile .= '<!-- } dropdown-user -->' . "\r";
} else {
  $admin_id = '';
  $admin_name = '';
  $admin_lastname = '';
  $admin_rol = '';
  $admin_file = '';
  $admin_moderator = '';
  $admin_wellcome = '';
  $html_profile = '';
  $framework_logo = '';
}
/* } User profile & framework data */

# Menu Acciones  ---------------------------------------------------------------------------------------------
$html_header = '';

if ($this->_controller != 'start') {
  if ($this->_controller != 'stats') {
    $html_header .= '<ul>';
    $html_header .= '<li><a class="btn btn-primary btn-sm" href="index.php?controller=' . $this->_controller . '&amp;action=index">' . $this->_m->getMessageEntites('view_navigator', 'dashboard') . '</a></li>';
    $html_header .= '<li><a class="btn btn-primary btn-sm" href="index.php?controller=' . $this->_controller . '&amp;action=listed">' . $this->_m->getMessageEntites('view_navigator', 'listed') . '</a></li>';
    $html_header .= '<li><a class="btn btn-primary btn-sm" href="index.php?controller=' . $this->_controller . '&amp;action=create&amp;pager_page=' . $this->_pager_page . '&amp;">' . $this->_m->getMessageEntites('view_navigator', 'create') . '</li>';
    $html_header .= '<li><a class="btn btn-primary btn-sm" href="index.php?controller=' . $this->_controller . '&amp;action=search">' . $this->_m->getMessageEntites('view_navigator', 'search') . '</a></li>';

    //if( ($this->_controller=='users' || $this->_controller=='productos') || $this->_controller=='users_trackings' || $this->_controller=='copys'){
    $html_header .= '<li><a class="btn btn-danger btn-sm" href="index.php?controller=' . $this->_controller . '&amp;action=export">' . $this->_m->getMessageEntites('view_navigator', 'download') . '</a></li>';
    //}
    if ($this->_controller == 'stocks') {
      $html_header .= '<li><a class="btn btn-danger btn-sm" href="index.php?controller=' . $this->_controller . '&amp;action=batchStocks">' . $this->_m->getMessageEntites('view_navigator', 'batchStock') . '</a></li>';
    }
    // if( $this->_controller=='cards' ){
    //   $html_header .= '<li><a class="btn btn-warning btn-sm" href="index.php?controller=' . $this->_controller . '&amp;action=makeCardsJson">'.$this->_m->getMessageEntites('view_navigator','create_json').'</a></li>';
    // }
    // $html_header .= '<li><a class="btn btn-info btn-sm" href="index.php?controller=' . $this->_controller . '&amp;action=exportBatchList">'.$this->_m->getMessageEntites('view_navigator','repository').'</a></li>';
    // $html_header .= '<li><a class="btn btn-danger btn-sm" href="index.php?controller=' . $this->_controller . '&amp;action=exportBatch">'.$this->_m->getMessageEntites('view_navigator','batch').'</a></li>';

    $html_header .= '<li>';
    $html_header .= '<div class="ibox-tools">';
    $html_header .= '    <a class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">';
    $html_header .= '        <i class="fa fa-wrench"></i>';
    $html_header .= '    </a>';
    $html_header .= '    <ul id="nestable-menu" class="dropdown-menu dropdown-user" x-placement="bottom-start" style="padding: 0 0 7px 0;">';

    $html_header .= '        <li id="expand-all"><a class="dropdown-item" href="index.php?controller=' . $this->_controller . '&amp;action=exportBatch">' . $this->_m->getMessageEntites('view_navigator', 'batch') . '</a></li>';
    $html_header .= '        <li id="collapse-all"><a class="dropdown-item" href="index.php?controller=' . $this->_controller . '&amp;action=exportBatchList">' . $this->_m->getMessageEntites('view_navigator', 'repository') . '</a></li>';
    $html_header .= '        <li id="expand-all">' . $csrf_post_form(array('controller' => $this->_controller, 'action' => 'exportBatchEraseAllFiles'), 'dropdown-item', '', $this->_m->getMessageEntites('view_navigator', 'batchDeleteAll')) . '</li>';
    $html_header .= '    </ul>';
    $html_header .= '</div>';
    $html_header .= '</li>';

    $html_header .= '</ul>';
  }
} elseif ($this->_controller == 'start') {
  if ($this->_action == 'errorsList') {
    $html_header .= '<ul>';
    $html_header .= '<li>' . $csrf_post_form(array('controller' => $this->_controller, 'action' => 'eraseAllErrors'), 'btn btn-danger btn-sm', '', $this->_m->getMessageEntites('view_navigator', 'erase_all_errors'), "Are you sure you want to DELETE all Files?\rCAUTION: This action can not be undone! ") . '</li>';
    $html_header .= '</ul>';
  } else if ($this->_action == 'eventsList') {
    $html_header .= '<ul>';
    $html_header .= '<li>' . $csrf_post_form(array('controller' => $this->_controller, 'action' => 'eraseAllEvents'), 'btn btn-danger btn-sm', '', $this->_m->getMessageEntites('view_navigator', 'erase_all_events'), "Are you sure you want to DELETE all Files?\rCAUTION: This action can not be undone") . '</li>';
    $html_header .= '</ul>';
  }
}

# Breadcrumbs {
$html_breadcrumbs = '';
if ($this->_controller == 'login') {
  $dato_carriada = 'Login';
} else {
  $dato_carriada = !empty($table_name) ? ucfirst(str_replace('_', ' ', mb_strtolower($table_name, 'UTF-8'))) : '';
}

$html_breadcrumbs .= '<li><a HREF="index.php">' . $this->_m->getMessageEntites('global', 'section') . '</a></li>' . "\r";

if (empty($this->_action)) {
  $html_breadcrumbs .= '<li CLASS="active"><strong>' . $dato_carriada . '</strong>' . "\r";
} else {
  $html_breadcrumbs .= '<li>' . $dato_carriada . '' . "\r";
}

$html_breadcrumbs .= '</li>' . "\r";

$dictionary_actions = array(
  'index' => 'Index',
  'listed' => 'Listado',
  'activate' => 'Activar',
  'edit' => 'Editar',
  'create' => 'Crear',
  'search' => 'Buscar',
  'talos01' => 'Insertar',
  'talos02' => 'Borar',
  'delete' => 'Borar',
  'disposition' => 'Ordenar',
  'export' => 'Exportar',
  'filterPaged' => 'Listado filtrado',
  'preview' => 'Vista Previa',
  'duplicate' => 'Duplicar',
  'listedAjax' => 'Listado Ajax',
  'runImport' => 'Importar',
  'version' => 'Versión',
  'help' => 'Ayuda',
  'license' => 'Licencia',
  'credits' => 'Creditos',
  'withoutPermissions' => 'Sin Permisos',
  'menu' => 'Menú',
  'api_credentials' => 'Credenciales de API',
  'errorsList' => 'Lista de Errores',
  'eventsList' => 'Lista de Eventos',
);

$action_name = array_key_exists($this->_action, $dictionary_actions) ? $dictionary_actions[$this->_action] : $this->_action;

if (!empty($this->_action)) {
  $html_breadcrumbs .= '<li CLASS="active"><strong>' . ucfirst(str_replace('_', ' ', mb_strtolower($action_name, 'UTF-8'))) . '</strong></li>' . "\r";
}
# } Breadcrumbs

# Footer
$html_footer = '<a href="' . CONFIG_HOST_NAME_FRONTEND . '" alt="Go to Front" target="_blank"><i class="fa fa-external-link-square" aria-hidden="true"></i></a>';
$html_footer .= ' | <a href="index.php?controller=start&amp;action=version">' . $this->_m->getMessageEntites('view_footer', 'version') . '</a> | <a href="index.php?controller=start&amp;action=help">' . $this->_m->getMessageEntites('view_footer', 'help') . '</a> | <a href="index.php?controller=start&amp;action=license">' . $this->_m->getMessageEntites('view_footer', 'license') . '</a> | <a href="index.php?controller=start&amp;action=credits">' . $this->_m->getMessageEntites('view_footer', 'credits') . '</a>';
if ($this->_controller != 'login') {
  if ($this->_data_admin['moderator'] == 1) {
    $html_footer .= ' | <a href="index.php?controller=start&amp;action=api_credentials" target="_blank">' . $this->_m->getMessageEntites('view_footer', 'api_credentials') . '</a>';
  }
}
$html_footer .= ' | <strong>Copyright</strong> {SMVC} © ' . date('Y');
# Global Buttons
$html_global_buttons = '<a CLASS="navbar-minimalize minimalize-styl-2 btn btn-primary " HREF="#"><i CLASS="fa fa-bars"></i></a>';
if ($this->_controller != 'login') {
  if ($this->_data_admin['moderator'] == 1) {
    // $html_global_buttons .= '<a CLASS="btn btn-primary minimalize-styled" HREF="../index.php" target="_blank">' . $this->_m->getMessageEntites('global', 'see_site') . '</a>';
    $html_global_buttons .= '<a CLASS="btn btn-primary minimalize-styled" HREF="../api/webservices.php" target="_blank">' . $this->_m->getMessageEntites('global', 'see_api') . '</a>';
  }
}
