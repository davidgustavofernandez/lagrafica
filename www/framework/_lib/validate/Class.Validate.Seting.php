<?php

/**
 * Valdiation meassages configuration
 */
$config['v_errors'] = array(

  // ESPAÑOL
  'esp_id_user' => array(
    'required' => 'Debe ingresar un Usuario',
    'not_empty' => 'Debe ingresar un Usuario',
    'alpha_numeric' => 'El Usuario debe contener sólo letras e números',
    'numeric' => 'El Usuario debe contener sólos números',
    'min_length' => 'El Usuario debe tener más de 6 caracteres',
    'max_length' => 'El Usuario debe tener menos de 9 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_id_setting_country_language' => array(
    'required' => 'Debe ingresar un País',
    'not_empty' => 'Debe ingresar un País',
    'length' => 'El País deve ser un caractere',
    'numeric' => 'El País deve conter apenas números',
    'min_length' => 'El País tiene que tener más que 1 caracteres',
    'max_length' => 'El País deve estar sob 3 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_first_name' => array(
    'required' => 'Debe ingresar un Nombre',
    'not_empty' => 'Debe ingresar un Nombre',
    'alpha' => 'El Nombre debe contener sólo letras',
    'min_length' => 'El Nombre tiene que tener más que 2 caracteres',
    'max_length' => 'El Nombre debe tener menos de 60 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_last_name' => array(
    'required' => 'Debe ingresar un Apellido',
    'not_empty' => 'Debe ingresar un Apellido',
    'alpha' => 'El Apellido debe contener sólo letras',
    'min_length' => 'El Apellido tiene que tener más que 2 caracteres',
    'max_length' => 'El Apellido debe tener menos de 50 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_email' => array(
    'required' => 'Debe ingresar un Email',
    'not_empty' => 'Debe ingresar un Email',
    'default' => 'El Email que introdujo no es válido',
    'email' => 'El Email no es válido',
    'min_length' => 'El Email deve ser superior a 6 caracteres',
  ),
  'esp_password' => array(
    'required' => 'Debe ingresar una Contraseña',
    'not_empty' => 'Debe ingresar una Contraseña',
    'alpha_numeric' => 'La Contraseña  debe contener sólo letras y números',
    'alpha_dash' => 'La Contraseña debe contener solo caracteres alfabéticos, números o guiones',
    'min_length' => 'La Contraseña tiene que tener más que 6 caracteres',
    'max_length' => 'La Contraseña tiene que tener menos que 30 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_cell_phone' => array(
    'required' => 'Debe ingresar un Teléfono Celular',
    'not_empty' => 'Debe ingresar un Teléfono Celular',
    'numeric' => 'El Teléfono Celular debe contener sólo números',
    'min_length' => 'El Teléfono Celular tiene que tener más que 7 caracteres',
    'max_length' => 'El Teléfono Celular tiene que tener menos que 255 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_id_form_type' => array(
    'required' => 'Debe ingresar el Motivo de la consulta',
    'not_empty' => 'Debe ingresar un Motivo de la consulta',
    'length' => 'El Motivo de la consulta debe tener entre 1 caracteres',
    'numeric' => 'El Motivo de la consulta debe contener solamente números',
    'alpha' => 'El mensaje debe contener sólo letras',
    'min_length' => 'El Motivo de la consulta debe tener más de 1 caracteres',
    'max_length' => 'El Motivo de la consulta debe tener menos 1 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_message' => array(
    'required' => 'Debe ingresar un Mensaje',
    'not_empty' => 'Debe ingresar un Mensaje',
    'alpha' => 'El Mensaje debe contener sólo letras',
    'min_length' => 'El Mensaje debe ser más de 5 caracteres',
    'max_length' => 'El Mensaje debe tener menos de 500 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_name' => array(
    'required' => 'Debe ingresar un Nombre',
    'not_empty' => 'Debe ingresar un Nombre',
    'alpha' => 'El Nombre debe contener sólo letras',
    'min_length' => 'El Nombre tiene que tener más que 2 caracteres',
    'max_length' => 'El Nombre debe tener menos de 150 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_phone' => array(
    'required' => 'Debe ingresar un Teléfono',
    'not_empty' => 'Debe ingresar un Teléfono',
    'numeric' => 'El Teléfono debe contener sólo números',
    'min_length' => 'El Teléfono tiene que tener más que 7 caracteres',
    'max_length' => 'El Teléfono tiene que tener menos que 255 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_id_user_type' => array(
    'required' => 'Debe ingresar el Tipo de usuario',
    'not_empty' => 'Debe ingresar un Tipo de usuario',
    'length' => 'El Tipo de usuario debe tener entre 1 caracteres',
    'numeric' => 'El Tipo de usuario debe contener solamente números',
    'min_length' => 'El Tipo de usuario debe tener más de 1 caracteres',
    'max_length' => 'El Tipo de usuario debe tener menos 1 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_idcard' => array(
    'required' => 'Debe ingresar Número de Identificación',
    'not_empty' => 'Debe ingresar Número de Identificación',
    'length' => 'Número de Identificación debe tener entre 1 caracteres',
    'numeric' => 'Número de Identificación debe contener solamente números',
    'min_length' => 'Número de Identificación debe tener más de 1 caracteres',
    'max_length' => 'Número de Identificación debe tener menos 1 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_birthday' => array(
    'required' => 'Debe ingresar La Fecha de Nacimiento',
    'not_empty' => 'Debe ingresar La Fecha de Nacimiento',
    'length' => 'La Fecha de Nacimiento debe tener entre 1 caracteres',
    'numeric' => 'La Fecha de Nacimiento debe contener solamente números',
    'validateDate' => 'La Fecha de Nacimiento inválido',
    'min_length' => 'La Fecha de Nacimiento debe tener más de 1 caracteres',
    'max_length' => 'La Fecha de Nacimiento debe tener menos 10 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_age' => array(
    'required' => 'Debe ingresar la Edad',
    'not_empty' => 'Debe ingresar la Edad',
    'length' => 'La Edad debe tener entre 1 caracteres',
    'numeric' => 'La Edad debe contener solamente números',
    'min_length' => 'La Edad debe tener más de 1 caracteres',
    'max_length' => 'La Edad debe tener menos 1 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_id_patient_maritalstate' => array(
    'required' => 'Debe ingresar el Estado Civil',
    'not_empty' => 'Debe ingresar el Estado Civil',
    'length' => 'El Estado Civil debe tener entre 1 caracteres',
    'numeric' => 'El Estado Civil debe contener solamente números',
    'min_length' => 'El Estado Civil debe tener más de 1 caracteres',
    'max_length' => 'El Estado Civil debe tener menos 10 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_ocupation' => array(
    'required' => 'Debe ingresar La Ocupación',
    'not_empty' => 'Debe ingresar La Ocupación',
    'alpha' => 'La Ocupación debe contener sólo letras',
    'min_length' => 'La Ocupación tiene que tener más que 2 caracteres',
    'max_length' => 'La Ocupación debe tener menos de 20 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_address' => array(
    'required' => 'Debe ingresar Una Dirección',
    'not_empty' => 'Debe ingresar Una Dirección',
    'alpha' => 'Dirección debe contener sólo letras',
    'min_length' => 'Dirección tiene que tener más que 2 caracteres',
    'max_length' => 'Dirección debe tener menos de 20 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_id_country_province' => array(
    'required' => 'Debe ingresar una Provincia',
    'not_empty' => 'Debe ingresar una Provincia',
    'length' => 'Provincia debe tener entre 1 caracteres',
    'numeric' => 'Provincia debe contener solamente números',
    'min_length' => 'Provincia debe tener más de 1 caracteres',
    'max_length' => 'Provincia debe tener menos 10 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_id_country_province_locality' => array(
    'required' => 'Debe ingresar una Localidad',
    'not_empty' => 'Debe ingresar una Localidad',
    'length' => 'Localidad debe tener entre 1 caracteres',
    'numeric' => 'Localidad debe contener solamente números',
    'min_length' => 'Localidad debe tener más de 1 caracteres',
    'max_length' => 'Localidad debe tener menos 10 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_localidad' => array(
    'required' => 'Debe ingresar una Localidad',
    'not_empty' => 'Debe ingresar una Localidad',
    'alpha' => 'Localidad debe contener sólo letras',
    'min_length' => 'Localidad tiene que tener más que 2 caracteres',
    'max_length' => 'Localidad debe tener menos de 20 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_id_user_gender' => array(
    'required' => 'Debe ingresar el Tipo Sexo',
    'not_empty' => 'Debe ingresar el Tipo Sexo',
    'length' => 'El Tipo Sexo debe tener entre 1 caracteres',
    'numeric' => 'El Tipo Sexo debe contener solamente números',
    'min_length' => 'El Tipo Sexo debe tener más de 1 caracteres',
    'max_length' => 'El Tipo Sexo debe tener menos 10 caracteres',
    'default' => 'Contenido no válido'
  ),


  'esp_user_name' => array(
    'required' => 'Debe ingresar un Nombre del Profesional que deriva',
    'not_empty' => 'Debe ingresar un Nombre del Profesional que deriva',
    'alpha' => 'Nombre del Profesional que deriva debe contener sólo letras',
    'min_length' => 'Nombre del Profesional que deriva tiene que tener más que 2 caracteres',
    'max_length' => 'Nombre del Profesional que deriva debe tener menos de 255 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_dni' => array(
    'required' => 'Debe ingresar un DNI',
    'not_empty' => 'Debe ingresar un DNI',
    'numeric' => 'El DNI debe contener sólo números',
    'min_length' => 'El DNI tiene que tener más que 7 caracteres',
    'max_length' => 'El DNI tiene que tener menos que 20 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_detail' => array(
    'required' => 'Debe ingresar un Detalle',
    'not_empty' => 'Debe ingresar un Detalle',
    'alpha' => 'Detalle debe contener sólo letras',
    'min_length' => 'Detalle tiene que tener más que 2 caracteres',
    'max_length' => 'Detalle debe tener menos de 255 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_id_user_avatar' => array(
    'required' => 'Debe ingresar un Avatar',
    'not_empty' => 'Debe ingresar un Avatar',
    'alpha_numeric' => 'El Avatar debe contener sólo letras e números',
    'numeric' => 'El Avatar debe contener sólos números',
    'min_length' => 'El Avatar debe tener más de 1 caracteres',
    'max_length' => 'El Avatar debe tener menos de 2 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_province_name' => array(
    'required' => 'Debe ingresar un Nombre de Provincia',
    'not_empty' => 'Debe ingresar un Nombre de Provincia',
    'alpha' => 'El Nombre de Provincia debe contener sólo letras',
    'min_length' => 'El Nombre de Provincia tiene que tener más que 2 caracteres',
    'max_length' => 'El Nombre de Provincia debe tener menos de 150 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_cuit_cuil' => array(
    'required' => 'Debe ingresar un CUIT / CUIL',
    'not_empty' => 'Debe ingresar un CUIT / CUIL',
    'numeric' => 'El CUIT / CUIL debe contener sólo números',
    'min_length' => 'El CUIT / CUIL tiene que tener más que 9 caracteres',
    'max_length' => 'El CUIT / CUIL tiene que tener menos que 13 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_price' => array(
    'required' => 'Debe ingresar un Precio',
    'not_empty' => 'Debe ingresar un Precio',
    //'length' => 'Precio debe tener entre 6 caracteres y 9',
    'numeric' => 'Precio debe contener solamente números (sin coma o caracter especial)',
    'decimal' => 'Precio debe contener solamente numeros con un . y 2 decimales',
    'min_length' => 'Precio debe tener más de 4 caracteres',
    'max_length' => 'Precio debe tener menos 12 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_price_real' => array(
    'required' => 'Debe ingresar un Precio de Lista',
    'not_empty' => 'Debe ingresar un Precio de Lista',
    //'length' => 'Precio de Lista debe tener entre 6 caracteres y 9',
    'numeric' => 'Precio de Lista debe contener solamente números (sin coma o caracter especial)',
    'decimal' => 'Precio de Lista debe contener solamente numeros con un . y 2 decimales',
    'min_length' => 'Precio de Lista debe tener más de 4 caracteres',
    'max_length' => 'Precio de Lista debe tener menos 12 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_wholesale_price' => array(
    'required' => 'Debe ingresar un Precio por Mayor',
    'not_empty' => 'Debe ingresar un Precio por Mayor',
    'length' => 'Precio por Mayor debe tener entre 6 caracteres y 9',
    'numeric' => 'Precio por Mayor debe contener solamente números (sin coma o caracter especial)',
    'decimal' => 'Precio por Mayor debe contener solamente numeros con un . y 2 decimales',
    'min_length' => 'Precio por Mayor debe tener más de 4 caracteres',
    'max_length' => 'Precio por Mayor debe tener menos 12 caracteres',
    'default' => 'Contenido no válido'
  ),
  'esp_cleaning_price' => array(
    'numeric' => 'Precio de Limpieza debe contener solamente numeros (sin coma o caracteres especiales)',
    'max_length' => 'Precio por Limpieza debe tener menos de 12 caracteres'
  ),
  'esp_company_name' => array(
    'required' => 'Debe ingresar un Nombre de la Empresa',
    'not_empty' => 'Debe ingresar un Nombre de la Empresa',
    'alpha' => 'El Nombre de la Empresa debe contener sólo letras',
    'min_length' => 'El Nombre de la Empresa tiene que tener más que 2 caracteres',
    'max_length' => 'El Nombre de la Empresa debe tener menos de 60 caracteres',
    'default' => 'Contenido no válido'
  ),






);
