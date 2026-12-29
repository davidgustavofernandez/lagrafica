<?php

/**
 * Upload, Trata los uploads
 * 
 * Upload trata todos los files que se envian al servidor en el caso que se le indique los trata (optimizando o haciendo copias a escala).
 * @author David Fernandez <fernandezdg@gmail.com>
 * @version 1.01 (10/05/2010 - 01/07/2025)
 * @package {SMVC} Simple Model View Controller
 */
/**
 * Upload class,
 * @package {SMVC} Simple Model View Controller
 * @subpackage Upload
 */
class Upload extends AppAbstractConnectInstance
{
	private $_table;
	private $_fields;
	private $_key;
	private $_pry_key;

	private $_files;
	private $_posteos;
	private $_folderDestino;
	private $_extPermitidas;

	private $_files_names;
	private $_files_names_secure = true;
	private $_files_quality = 100;
	private $_posteos_names;
	private $_message = '';
	private $_fileName = '';
	private $_ico_images = array();
	private $_ico_has_requirements = false;
	private $_ico_sizes = array();
	private $_make_ico = false;
	private $_make_extra_sizes = false;
	private $_extra_sizes = array();

	public function setTable($table)
	{
		$this->_table = $table;
	}
	public function setFields($fields)
	{
		$this->_fields = $fields;
	}
	public function setKey($key = '')
	{
		$this->_key = $key;
	}
	public function setPryKey($pry_key = '')
	{
		$this->_pry_key = $pry_key;
	}
	public function setFiles($files)
	{
		$this->_files = $files;
	}
	public function setFilesNamesSecure($secure)
	{
		$this->_files_names_secure = $secure;
	}
	public function setFilesQuality($quality)
	{
		$this->_files_quality = $quality;
	}
	public function setPosteos($posteos)
	{
		$this->_posteos = $posteos;
	}
	public function setFolderDestino($folderDestino)
	{
		$this->_folderDestino = $folderDestino;
	}
	public function setExtPermitidas($extPermitidas)
	{
		$this->_extPermitidas = $extPermitidas;
	}
	public function setExtraSizes($sizes)
	{
		$this->_make_extra_sizes = true;
		$this->_extra_sizes = $sizes;
	}
	public function getFileName()
	{
		return $this->_fileName;
	}
	public function makeIco($sizes)
	{
		$this->_make_ico = true;
		$this->_ico_sizes = $sizes;
	}

	public function setUpload() //INSTANCIAMOS oopConn
	{}

	public function getUpload() //TRATAMIENTO DE UPLOADS 
	{
		$this->_files_names = array_keys($this->_files); //recupero todas las keys de file
		$this->_posteos_names = array_keys($this->_posteos); //recupero todas las keys del post

		for ($i = 0; $i < count($this->_files); $i++) {
			$resize = "0:0:0:0";
			if (!empty($this->_files[$this->_files_names[$i]]['name']) and $this->_files[$this->_files_names[$i]]['size'] > 0) {
				for ($j = 0; $j < count($this->_posteos_names); $j++) //loop de las keys del post
				{
					if ($this->_posteos_names[$j] == $this->_files_names[$i] . '_resize_limit') {
						$resize = (isset($this->_posteos[$this->_posteos_names[$j]])) ? $this->_posteos[$this->_posteos_names[$j]] : "0:0:0:0";
					};
				}
				// echo 'File name: ' . $this->_files_names[$i] . '<br>';
				// echo 'Resize: ' . $resize . '<br>';
				// echo 'FolderDestino: ' . $this->_folderDestino[$i] . '<br>';
				// echo 'File: ' . $this->_files[$this->_files_names[$i]]['size'];
				// echo '<br>';
				$fileName = $this->getUploadFile($this->_files[$this->_files_names[$i]], $resize, $this->_folderDestino[$i], $this->_files_names[$i]);
			} else {
				$this->_message = $this->_message . '|sin archivos';
			}
		}

		// exit();

		$this->_message = $this->_message . '|fin de upload';
		return $this->_message;
	}

	public function getUploadDelete() //BORRA TODOS LOS ARCHIVOS QUE SON PASADOS COMO PARAMETRO SIE EL PARAMETRO TIENE EL PREFIJO "delete_" LO TRATAMOS SINO, NADA
	{
		$this->_posteos_names = array_keys($this->_posteos); //recupero todas las keys del post

		for ($i = 0; $i < count($this->_posteos_names); $i++) //loop de las keys post post
		{

			if ((substr($this->_posteos_names[$i], 0, 7) == "delete_") and ($this->_posteos[$this->_posteos_names[$i]] != '') and !empty($this->_posteos_names[$i]) and !empty($this->_posteos[$this->_posteos_names[$i]])) //para eliminar tiene la keys que vienen por post tiene que tener "delete_" como prefijo mas el nombre del archivo a eliminar
			{
				/*
				echo $this->_posteos_names[$i];
				echo '<br>';
				echo $this->_posteos[$this->_posteos_names[$i]];
				exit();
				*/
				for ($j = 0; $j < count($this->_folderDestino); $j++) //loop de los flders donde se guardaron 
				{
					if (file_exists($this->_folderDestino[$j] . 'big/' . $this->_posteos[$this->_posteos_names[$i]]) && !empty($this->_posteos[$this->_posteos_names[$i]])) {
						@unlink($this->_folderDestino[$j] . 'big/' . $this->_posteos[$this->_posteos_names[$i]]);
					}
					if (file_exists($this->_folderDestino[$j] . 'small/' . $this->_posteos[$this->_posteos_names[$i]]) && !empty($this->_posteos[$this->_posteos_names[$i]])) {
						@unlink($this->_folderDestino[$j] . 'small/' . $this->_posteos[$this->_posteos_names[$i]]);
					}
					if (file_exists($this->_folderDestino[$j] . 'thumb/' . $this->_posteos[$this->_posteos_names[$i]]) && !empty($this->_posteos[$this->_posteos_names[$i]])) {
						@unlink($this->_folderDestino[$j] . 'thumb/' . $this->_posteos[$this->_posteos_names[$i]]);
					}
					if (file_exists($this->_folderDestino[$j] . 'media/' . $this->_posteos[$this->_posteos_names[$i]]) && !empty($this->_posteos[$this->_posteos_names[$i]])) {
						@unlink($this->_folderDestino[$j] . 'media/' . $this->_posteos[$this->_posteos_names[$i]]);
					}

					$nombreCampo = str_replace("delete_", "", $this->_posteos_names[$i]);

					###TRATAR
					$cl = new QueryMethods();
					$cl->setConn($this->_conn);
					$cl->injectionInsert("update " . $this->_table . " set $nombreCampo = '' where " . $this->_pry_key . " = '" . $this->_key . "'"); //reseteo campo

					$this->_message = $this->_message . '|archivo eliminado';
				}
			}
		}
	}

	public function getUploadFile($file, $resizeLimit, $folderDestino, $campo) //SUBE ARCHIVO Y RESIZEA SI EXISTE EL CAMPO OCULTO {$VAR}_resize_limit
	{
		if (
			!is_array($file) ||
			!isset($file['name'], $file['tmp_name'], $file['size'], $file['error']) ||
			!is_scalar($file['name']) ||
			!is_scalar($file['tmp_name']) ||
			!is_scalar($file['size']) ||
			!is_scalar($file['error']) ||
			!is_scalar($resizeLimit) ||
			$file['error'] != UPLOAD_ERR_OK ||
			!is_uploaded_file($file['tmp_name'])
		) {
			$this->_message = $this->_message . ' | error en la carga';
			$this->_fileName = '';
			return false;
		}

		$extencionValidacion = explode('.', $file['name']);
		$extArchivoValidacion = '.' . strtolower(end($extencionValidacion));

		if (!in_array($extArchivoValidacion, $this->_extPermitidas)) {
			$this->_message = $this->_message . '|formato no valido.|formato no valido';
			$this->_fileName = '';
			return false;
		}

		$limit = explode(':', $resizeLimit);
		if (count($limit) < 4) {
			$this->_message = $this->_message . ' | error en la carga';
			$this->_fileName = '';
			return false;
		}

		$prevalidarImagen = ($resizeLimit != "") and (($extArchivoValidacion == '.jpg') || ($extArchivoValidacion == '.jpeg') || ($extArchivoValidacion == '.gif') || ($extArchivoValidacion == '.png') || ($extArchivoValidacion == '.webp')) and ($resizeLimit != '0:0:0:0');
		if ($prevalidarImagen) {
			$im_info_validacion = @getimagesize($file['tmp_name']);
			$imagen_validacion = false;

			if ($im_info_validacion !== false) {
				switch ($im_info_validacion[2]) {
					case 1:
						$imagen_validacion = @imagecreatefromgif($file['tmp_name']);
						break;
					case 2:
						$imagen_validacion = @imagecreatefromjpeg($file['tmp_name']);
						break;
					case 3:
						$imagen_validacion = @imagecreatefrompng($file['tmp_name']);
						break;
					case IMAGETYPE_WEBP:
						$imagen_validacion = @imagecreatefromwebp($file['tmp_name']);
						break;
				}
			}

			if ($imagen_validacion === false) {
				$this->_message = $this->_message . ' | error en la carga';
				$this->_fileName = '';
				return false;
			}

			imagedestroy($imagen_validacion);
		}

		# BUSCAMOS SI EN LA TABLA EXISTE UNA IMAGEN CON EL MISMO NOMBRE
		// $cl = new QueryMethods();
		// $cl->setConn($this->_conn);
		// $check_quantity = $cl->injection("SELECT count($campo) as exist FROM ".$this->_table." WHERE $campo = '".$file['name']."'");

		// $first_check = $this->checkIfExistOnTable($this->_table,$campo,$file['name']);

		// if(!empty($first_check)){
		// 	$check_quantity_number = $first_check;
		// }
		// else
		// {
		// 	$check_quantity_number = 0;
		// }
		// echo $check_quantity_number;
		// exit();

		if ($this->_files_names_secure == true) {
			$for_name = date("dmY_His", time()) . "_" . rand(10000000, 20000000); // GENERO NOMBRE PARA LA IMAGEN FINAL
			$extencion = explode(".", $file['name']);
			$extArchivo = '.' . strtolower(end($extencion));
			$new_filename = $for_name . $extArchivo;
			$new_filename_return = $for_name . $extArchivo;
		} else {
			$new_filename = $file['name'];

			# First validation
			$check_quantity = $this->checkIfExistOnTable($this->_table, $campo, $file['name'], 0);

			// echo 'check_quantity:'.$check_quantity.'----<br>';

			if (!empty($check_quantity)) {
				$extencion = explode(".", $file['name']);
				$extArchivo = '.' . strtolower(end($extencion));
				$add_to_name = '';

				for ($i = 1; $i <= $check_quantity; $i++) {
					$add_to_name = $add_to_name . ' - copia';
				}

				$new_filename_return = $extencion[0] . $add_to_name . $extArchivo;
			} else {
				$extencion = explode(".", $file['name']);
				$extArchivo = '.' . strtolower(end($extencion));
				$new_filename_return = $file['name'];
			}
		}
		// echo '|'.$check_quantity;
		// echo '<br>->'.$new_filename_return;
		// exit();

		// ANTES QUE NADA COPIO ARCHIVO A CARPETA $folderDestino PARA RE UTILIZARLO
		if (!move_uploaded_file($file['tmp_name'], $folderDestino . $new_filename_return)) {
			$this->_message = $this->_message . ' | error en la carga';
			$this->_fileName = '';
			return false;
		}
		chmod($folderDestino . $new_filename_return, 0777);
		//chgrp($folderDestino.$new_filename, 'root');
		//chown($folderDestino.$new_filename, 'root');

		// rename($folderDestino.$new_filename, $folderDestino.$new_filename_return); // CHANGE TO NEW NAME
		// chmod($folderDestino.$new_filename_return, 0777);
		// echo $folderDestino.$new_filename_return;
		// exit();

		// Obtenemos direscitvas de tamaños y formato de salda
		if ($resizeLimit != '0:0:0:0') {
			$limit = explode(':', $resizeLimit);
		}

		$generaThumb 	= $limit[0] != '0' ? true : false;
		$generaSmall 	= $limit[1] != '0' ? true : false;
		$generaBig 		= $limit[2] != '0' ? true : false;
		$cargaDirecta 	= $limit[3] == 'true' ? true : false;
		$formatoSalida 	= !empty($limit[4]) ? $limit[4] : false;

		// APLICO RESIZE Y GENERO LAS IMAGENES EN CARPETAS 'BIG' 'SMALL' 'THUMB'
		if ((in_array($extArchivo, $this->_extPermitidas)) and ($resizeLimit != "") and (($extArchivo == '.jpg') || ($extArchivo == '.jpeg') || ($extArchivo == '.gif') || ($extArchivo == '.png') || ($extArchivo == '.webp')) and ($resizeLimit != '0:0:0:0')) //UPLOAD// EVALUO SI ES FORMATO PERMITIDO, IMAGEN y SI $resizeLimit!='0:0', SI NO EVALUO SI ES FORMATO PERMITIDO, O NADA
		{
			$im_info = @getimagesize($folderDestino . $new_filename_return);
			$imagen = false;

			// Ponemos "imagen" en memoria
			if ($im_info !== false) {
				switch ($im_info[2]) {
					case 1:
						$imagen = @imagecreatefromgif($folderDestino . $new_filename_return);
						break;
					case 2:
						$imagen = @imagecreatefromjpeg($folderDestino . $new_filename_return);
						break;
					case 3:
						$imagen = @imagecreatefrompng($folderDestino . $new_filename_return);
						break;
					case IMAGETYPE_WEBP:
						$imagen = @imagecreatefromwebp($folderDestino . $new_filename_return);
						break;
				}
			}

			if (($imagen === false) || (!$imagen)) {
				if (file_exists($folderDestino . $new_filename_return)) {
					@unlink($folderDestino . $new_filename_return);
				}
				die('en la carga');
			}

			if ($generaThumb	== true) {
				$thumb_max 	= $limit[0];
			} // small
			if ($generaSmall	== true) {
				$small_max 	= $limit[1];
			} // small
			if ($generaBig	== true) {
				$big_max 		= $limit[2];
			} // big

			if ($im_info[0] > $im_info[1]) {
				if ($generaThumb == true) {
					$thumb_w = (int) $thumb_max;
					$thumb_h = (int) (($im_info[1] / $im_info[0]) * $thumb_max);
				}
				if ($generaSmall == true) {
					$small_w = (int) $small_max;
					$small_h = (int) (($im_info[1] / $im_info[0]) * $small_max);
				}
				if ($generaBig == true) {
					$big_w = (int) $big_max;
					$big_h = (int) (($im_info[1] / $im_info[0]) * $big_max);
				}
			} else {
				if ($generaThumb == true) {
					$thumb_w = (int) (($im_info[0] / $im_info[1]) * $thumb_max);
					$thumb_h = (int) $thumb_max;
				}
				if ($generaSmall == true) {
					$small_w = (int) (($im_info[0] / $im_info[1]) * $small_max);
					$small_h = (int) $small_max;
				}
				if ($generaBig == true) {
					$big_w = (int) (($im_info[0] / $im_info[1]) * $big_max);
					$big_h = (int) $big_max;
				}
			}

			if ($generaThumb == true) {
				$thumb = imagecreatetruecolor($thumb_w, $thumb_h);
				if ($extArchivo == '.png' || $extArchivo == '.webp') {
					imagealphablending($thumb, false);
					imagesavealpha($thumb, true);
				}
				imagecopyresampled($thumb, $imagen, 0, 0, 0, 0, $thumb_w, $thumb_h, imagesx($imagen), imagesy($imagen));
			};

			if ($generaSmall == true) {
				$small = imagecreatetruecolor($small_w, $small_h);
				if ($extArchivo == '.png' || $extArchivo == '.webp') {
					imagealphablending($small, false);
					imagesavealpha($small, true);
				}
				imagecopyresampled($small, $imagen, 0, 0, 0, 0, $small_w, $small_h, imagesx($imagen), imagesy($imagen));
			};

			if ($generaBig == true) {
				$big = imagecreatetruecolor($big_w, $big_h);
				if ($extArchivo == '.png' || $extArchivo == '.webp') {
					imagealphablending($big, false);
					imagesavealpha($big, true);
				}
				imagecopyresampled($big, $imagen, 0, 0, 0, 0, $big_w, $big_h, imagesx($imagen), imagesy($imagen));
			};

			imagedestroy($imagen);

			if ($generaThumb == true) {
				if (!empty($formatoSalida)) {
					$final_filename_return = str_replace($extArchivo, "." . $formatoSalida, $new_filename_return);
					if ($formatoSalida == 'jpg') {
						imagejpeg($thumb, $folderDestino . 'thumb/' . $final_filename_return, $this->_files_quality);
					} else if ($formatoSalida == 'png') {
						imagesavealpha($thumb, true);
						imagepng($thumb, $folderDestino . 'thumb/' . $final_filename_return, 0);
					} else if ($formatoSalida == 'webp') {
						imagewebp($thumb, $folderDestino . 'thumb/' . $final_filename_return, $this->_files_quality);
					}
					chmod($folderDestino . 'thumb/' . $final_filename_return, 0777);
				} else {
					if ($extArchivo == '.jpg' or $extArchivo == '.jpeg') {
						imagejpeg($thumb, $folderDestino . 'thumb/' . $new_filename_return, $this->_files_quality);
					} else if ($extArchivo == '.png') {
						imagesavealpha($thumb, true);
						imagepng($thumb, $folderDestino . 'thumb/' . $new_filename_return, 0);
					} else if ($extArchivo == '.gif') {
						imagegif($thumb, $folderDestino . 'thumb/' . $new_filename_return);
					} else if ($extArchivo == '.webp') {
						imagewebp($thumb, $folderDestino . 'thumb/' . $new_filename_return, $this->_files_quality);
					} else {
						imagejpeg($thumb, $folderDestino . 'thumb/' . $new_filename_return, $this->_files_quality);
					}

					chmod($folderDestino . 'thumb/' . $new_filename_return, 0777);
					//chgrp($folderDestino.'thumb/'.$new_filename_return, 'root');
				}
			};

			if ($generaSmall == true) {
				if (!empty($formatoSalida)) {
					$final_filename_return = str_replace($extArchivo, "." . $formatoSalida, $new_filename_return);
					if ($formatoSalida == 'jpg') {
						imagejpeg($small, $folderDestino . 'small/' . $final_filename_return, $this->_files_quality);
					} else if ($formatoSalida == 'png') {
						imagesavealpha($small, true);
						imagepng($small, $folderDestino . 'small/' . $final_filename_return, 0);
					} else if ($formatoSalida == 'webp') {
						imagewebp($small, $folderDestino . 'small/' . $final_filename_return, $this->_files_quality);
					}
					chmod($folderDestino . 'small/' . $final_filename_return, 0777);
				} else {
					if ($extArchivo == '.jpg' or $extArchivo == '.jpeg') {
						imagejpeg($small, $folderDestino . 'small/' . $new_filename_return, $this->_files_quality);
					} else if ($extArchivo == '.png') {
						imagesavealpha($small, true);
						imagepng($small, $folderDestino . 'small/' . $new_filename_return, 0);
					} else if ($extArchivo == '.gif') {
						imagegif($small, $folderDestino . 'small/' . $new_filename_return);
					} else if ($extArchivo == '.webp') {
						imagewebp($small, $folderDestino . 'small/' . $new_filename_return, $this->_files_quality);
					} else {
						imagejpeg($small, $folderDestino . 'small/' . $new_filename_return, $this->_files_quality);
					}

					chmod($folderDestino . 'small/' . $new_filename_return, 0777);
				}
			};

			if ($generaBig == true) {
				if (!empty($formatoSalida)) {
					$final_filename_return = str_replace($extArchivo, "." . $formatoSalida, $new_filename_return);
					if ($formatoSalida == 'jpg') {
						imagejpeg($big, $folderDestino . 'big/' . $final_filename_return, $this->_files_quality);
					} else if ($formatoSalida == 'png') {
						imagesavealpha($big, true);
						imagepng($big, $folderDestino . 'big/' . $final_filename_return, 0);
					} else if ($formatoSalida == 'webp') {
						imagewebp($big, $folderDestino . 'big/' . $final_filename_return, $this->_files_quality);
					}
					chmod($folderDestino . 'big/' . $final_filename_return, 0777);
				} else {
					if ($extArchivo == '.jpg' or $extArchivo == '.jpeg') {
						imagejpeg($big, $folderDestino . 'big/' . $new_filename_return, $this->_files_quality);
					} else if ($extArchivo == '.png') {
						imagesavealpha($big, true);
						imagepng($big, $folderDestino . 'big/' . $new_filename_return, 0);
					} else if ($extArchivo == '.gif') {
						imagegif($big, $folderDestino . 'big/' . $new_filename_return);
					} else if ($extArchivo == '.webp') {
						imagewebp($big, $folderDestino . 'big/' . $new_filename_return, $this->_files_quality);
					} else {
						imagejpeg($big, $folderDestino . 'big/' . $new_filename_return, $this->_files_quality);
					}

					chmod($folderDestino . 'big/' . $new_filename_return, 0777);
				}

				if (!empty($formatoSalida)) {
					if ($formatoSalida == 'jpg') {
						if ($this->_make_extra_sizes === true && !empty($_FILES['favicon']['name'])) {
							foreach ((array) $this->_extra_sizes as $size) {
								$temp_file_in = $folderDestino . 'big/' . $for_name . '.jpg';
								$temp_file_out = $folderDestino . 'ico/' . $size . '_' . $for_name . '.jpg';
								$this->makeRsampleImage($temp_file_in, $temp_file_out, $size);
							}
						}

						if ($this->_make_ico === true && !empty($_FILES['favicon']['name'])) {
							foreach ((array) $this->_ico_sizes as $size) {
								$this->addImage($folderDestino . 'big/' . $for_name . '.jpg', $size);
								$this->saveIco($folderDestino . 'ico/' . $size . '_' . $for_name . '.ico');
							}
						}
					} else if ($formatoSalida == 'png') {
						if ($this->_make_extra_sizes === true && !empty($_FILES['favicon']['name'])) {
							foreach ((array) $this->_extra_sizes as $size) {
								$temp_file_in = $folderDestino . 'big/' . $for_name . '.png';
								$temp_file_out = $folderDestino . 'ico/' . $size . '_' . $for_name . '.png';
								$this->makeRsampleImage($temp_file_in, $temp_file_out, $size);
							}
						}

						if ($this->_make_ico === true && !empty($_FILES['favicon']['name'])) {
							foreach ((array) $this->_ico_sizes as $size) {
								$this->addImage($folderDestino . 'big/' . $for_name . '.png', $size);
								$this->saveIco($folderDestino . 'ico/' . $size . '_' . $for_name . '.ico');
							}
						}
					}
				}
			};

			if ($generaThumb == true) {
				imagedestroy($thumb);
			};
			if ($generaSmall == true) {
				imagedestroy($small);
			};
			if ($generaBig == true) {
				imagedestroy($big);
			};

			###TRATAR
			/*
			echo "update ".$this->_table." set $campo = '".$new_filename_return."' where ".$this->_pry_key." = '".$this->_key."'";
			exit();
			*/

			if (!empty($formatoSalida)) {
				$final_filename_return = str_replace($extArchivo, "." . $formatoSalida, $new_filename_return);
				$cl = new QueryMethods();
				$cl->setConn($this->_conn);
				$cl->injectionInsert("update " . $this->_table . " set $campo = '" . $final_filename_return . "' where " . $this->_pry_key . " = '" . $this->_key . "'"); //reseteo campo
				$this->_message = $this->_message . '|cargado' . $final_filename_return;
				$this->_fileName = $final_filename_return;
			} else {
				$cl = new QueryMethods();
				$cl->setConn($this->_conn);
				$cl->injectionInsert("update " . $this->_table . " set $campo = '" . $new_filename_return . "' where " . $this->_pry_key . " = '" . $this->_key . "'"); //reseteo campo
				$this->_message = $this->_message . '|cargado' . $new_filename_return;
				$this->_fileName = $new_filename_return;
			}
		} else {
			$this->_message = $this->_message . '|formato no valido.';
			$this->_fileName = '';
		} //FIN DE UPLOAD IMAGENES

		// echo $cargaDirecta;
		// exit();
		if ((in_array($extArchivo, $this->_extPermitidas)) and ($cargaDirecta == true)) //upload de archivos 
		{
			copy($folderDestino . $new_filename_return, $folderDestino . 'media/' . $new_filename_return);
			chmod($folderDestino . 'media/' . $new_filename_return, 0777);

			// ###TRATAR
			$cl = new QueryMethods();
			$cl->setConn($this->_conn);
			$cl->injectionInsert("update " . $this->_table . " set $campo = '" . $new_filename_return . "' where " . $this->_pry_key . " = '" . $this->_key . "'"); //reseteo campo

			$this->_message = $this->_message . '|cargado|' . $new_filename_return;
			$this->_fileName = $new_filename_return;
		} else {
			$this->_message = $this->_message . '|formato no valido';
			$this->_fileName = '';
		} //FIN DE UPLOAD ARCHIVO

		// BORRO IMAGEN ORIGINAL
		if (file_exists($folderDestino . $new_filename_return) == true) {
			@unlink($folderDestino . $new_filename_return);
		}
	} //FIN UploadFile()



	public function checkIfExistOnTable($table, $column, $valor, $iteration)
	{
		// echo 'Iteration:'.$iteration.'<br>';
		// echo 'Valor:'.$valor.'<br>';
		// echo '----------------------<br>';
		$cl = new QueryMethods();
		$cl->setConn($this->_conn);
		$check = $cl->injection("SELECT count($column) as exist FROM $table WHERE $column = '" . $valor . "'");
		$add_to_name = '';

		if (is_array($check) && !empty($check[0]->exist)) {
			$extencion = explode(".", $valor);
			$fileExtencion = '.' . strtolower(end($extencion));
			$add_to_name = $add_to_name . ' - copia';
			$fileName = str_replace($fileExtencion, '', $valor) . $add_to_name . $fileExtencion;
			$iteration = $iteration + 1;

			return $this->checkIfExistOnTable($table, $column, $fileName, $iteration);
		}
		return $iteration;
	}

	private function makeRsampleImage($file_in, $file_out, $size = '32')
	{

		$extencion = explode(".", $file_in);
		$extArchivo = '.' . strtolower(end($extencion));
		$im_info = getimagesize($file_in);

		switch ($im_info[2]) {
			case 1:
				$temp_imagen = @imagecreatefromgif($file_in) or die('Error en la carga');
				break;
			case 2:
				$temp_imagen = @imagecreatefromjpeg($file_in) or die('Error en la carga');
				break;
			case 3:
				$temp_imagen = @imagecreatefrompng($file_in) or die('Error en la carga');
				break;
		}

		$new_image = imagecreatetruecolor($size, $size);
		if ($extArchivo == '.png') {
			imagealphablending($new_image, false);
		}
		imagecopyresampled($new_image, $temp_imagen, 0, 0, 0, 0, $size, $size, imagesx($temp_imagen), imagesy($temp_imagen));
		// imagecopyresampled($big, $imagen, 0, 0, 0, 0, $big_w, $big_h, imagesx($imagen), imagesy($imagen));

		imagedestroy($temp_imagen);

		imagesavealpha($new_image, true);
		imagepng($new_image, $file_out, 0);
		chmod($file_out, 0777);

		imagedestroy($new_image);
	}

	/* ICO */
	public function checkRequiredFunctions()
	{
		$required_functions = array(
			'getimagesize',
			'imagecreatefromstring',
			'imagecreatetruecolor',
			'imagecolortransparent',
			'imagecolorallocatealpha',
			'imagealphablending',
			'imagesavealpha',
			'imagesx',
			'imagesy',
			'imagecopyresampled',
		);

		foreach ($required_functions as $function) {
			if (! function_exists($function)) {
				error_log("The ICO class was unable to find the $function function, which is part of the GD library. Ensure that the system has the GD library installed and that PHP has access to it through a PHP interface, such as PHP's GD module. Since this function was not found, the library will be unable to create ICO files.");
				// trigger_error("The ICO class was unable to find the $function function, which is part of the GD library. Ensure that the system has the GD library installed and that PHP has access to it through a PHP interface, such as PHP's GD module. Since this function was not found, the library will be unable to create ICO files.");
				return "The ICO class was unable to find the $function function, which is part of the GD library. Ensure that the system has the GD library installed and that PHP has access to it through a PHP interface, such as PHP's GD module. Since this function was not found, the library will be unable to create ICO files.";
			}
		}

		$this->_ico_has_requirements = true;
		return true;
	}

	public function addImage($file_in, $sizes = array())
	{
		if (! $this->_ico_has_requirements) {
			return false;
		}

		$extencion = explode(".", $file_in);
		$extArchivo = '.' . strtolower(end($extencion));
		$im_info = getimagesize($file_in);

		switch ($im_info[2]) {
			case 1:
				$temp_imagen = @imagecreatefromgif($file_in) or die('Error en la carga');
				break;
			case 2:
				$temp_imagen = @imagecreatefromjpeg($file_in) or die('Error en la carga');
				break;
			case 3:
				$temp_imagen = @imagecreatefrompng($file_in) or die('Error en la carga');
				break;
		}
		// error_log('ADD IMAGE');
		// error_log($file_in);
		// error_log(json_encode($sizes));

		if (empty($sizes)) {
			$sizes = array(imagesx($temp_imagen), imagesy($temp_imagen));
		}

		foreach ((array) $sizes as $size) {
			$new_image = imagecreatetruecolor($size, $size);
			if ($extArchivo == '.png') {
				imagealphablending($new_image, false);
				imagesavealpha($new_image, true);
			}
			if (false === imagecopyresampled($new_image, $temp_imagen, 0, 0, 0, 0, $size, $size, imagesx($temp_imagen), imagesy($temp_imagen))) {
				error_log('ERROR imagecopyresampled');
			};

			$this->_addImageData($new_image);
		}

		// unset($file_data);
		imagedestroy($temp_imagen);

		return true;
	}

	/**
	 * Write the ICO file data to a file path.
	 *
	 * @param string $file Path to save the ICO file data into.
	 * @return boolean true on success and false on failure.
	 */
	public function saveIco($file)
	{
		if (! $this->_ico_has_requirements)
			return false;

		if (false === ($data = $this->_getIcoData()))
			return false;

		if (false === ($fh = fopen($file, 'w')))
			return false;

		if (false === (fwrite($fh, $data))) {
			fclose($fh);
			return false;
		}

		fclose($fh);
		chmod($file, 0777);
		$this->_ico_images = array();

		return true;
	}

	/**
	 * Generate the final ICO data by creating a file header and adding the image data.
	 *
	 * @access private
	 */
	private function _getIcoData()
	{
		if (! is_array($this->_ico_images) || empty($this->_ico_images))
			return false;

		$data = pack('vvv', 0, 1, 1);
		$pixel_data = '';
		$icon_dir_entry_size = 16;
		$offset = 6 + ($icon_dir_entry_size * 1);
		$data .= pack('CCCCvvVV', $this->_ico_images['width'], $this->_ico_images['height'], $this->_ico_images['color_palette_colors'], 0, 1, $this->_ico_images['bits_per_pixel'], $this->_ico_images['size'], $offset);
		$pixel_data .= $this->_ico_images['data'];
		$offset += $this->_ico_images['size'];
		$data .= $pixel_data;
		unset($pixel_data);

		return $data;
	}

	/**
	 * Take a GD image resource and change it into a raw BMP format.
	 *
	 * @access private
	 */
	private function _addImageData($im)
	{
		$width = imagesx($im);
		$height = imagesy($im);
		$pixel_data = array();
		$opacity_data = array();
		$current_opacity_val = 0;

		for ($y = $height - 1; $y >= 0; $y--) {
			for ($x = 0; $x < $width; $x++) {
				$color = imagecolorat($im, $x, $y);
				$alpha = ($color & 0x7F000000) >> 24;
				$alpha = (1 - ($alpha / 127)) * 255;
				$color &= 0xFFFFFF;
				$color |= 0xFF000000 & ($alpha << 24);
				$pixel_data[] = $color;
				$opacity = ($alpha <= 127) ? 1 : 0;
				$current_opacity_val = ($current_opacity_val << 1) | $opacity;
				if ((($x + 1) % 32) == 0) {
					$opacity_data[] = $current_opacity_val;
					$current_opacity_val = 0;
				}
			}

			if (($x % 32) > 0) {
				while (($x++ % 32) > 0) {
					$current_opacity_val = $current_opacity_val << 1;
				}
				$opacity_data[] = $current_opacity_val;
				$current_opacity_val = 0;
			}
		}

		$image_header_size = 40;
		$color_mask_size = $width * $height * 4;
		$opacity_mask_size = (ceil($width / 32) * 4) * $height;
		$data = pack('VVVvvVVVVVV', 40, $width, ($height * 2), 1, 32, 0, 0, 0, 0, 0, 0);

		foreach ($pixel_data as $color) {
			$data .= pack('V', $color);
		}

		foreach ($opacity_data as $opacity) {
			$data .= pack('N', $opacity);
		}

		$image = array(
			'width'                => $width,
			'height'               => $height,
			'color_palette_colors' => 0,
			'bits_per_pixel'       => 32,
			'size'                 => $image_header_size + $color_mask_size + $opacity_mask_size,
			'data'                 => $data,
		);
		error_log('IMAGE');
		error_log(json_encode($image));

		$this->_ico_images = $image;
	}
} //FIN oopUpload
