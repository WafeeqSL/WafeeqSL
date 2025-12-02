<?php
include_once __DIR__ . '/Imager.php';
class Image{
	private function wafeeq_strrpos(string $string, string $needle, int $offset = 0) {
		return mb_strrpos($string, $needle, $offset);
	}
	private function wafeeq_substr(string $string, int $offset, ?int $length = null) {
		return mb_substr($string, $offset, $length);
	}
	public function no_resize(string $filename): string {
		return URL_HOST_WEB . $filename;
	}
	public function resize(string $filename, int $width, int $height, string $default = ''): string {
		if (!is_file(DIR_PATH . $filename) || substr(str_replace('\\', '/', realpath(DIR_PATH . $filename)), 0, strlen(DIR_PATH)) != DIR_PATH) {
			return '';
		}

		$extension = pathinfo($filename, PATHINFO_EXTENSION);

		$image_old = $filename;
		$image_new = 'cache/' . $this->wafeeq_substr($filename, 0, $this->wafeeq_strrpos($filename, '.')) . '-' . (int)$width . 'x' . (int)$height . '.' . $extension;

		if (!is_file(DIR_PATH . $image_new) || (filemtime(DIR_PATH . $image_old) > filemtime(DIR_PATH . $image_new))) {
			list($width_orig, $height_orig, $image_type) = getimagesize(DIR_PATH . $image_old);
				 
			if (!in_array($image_type, [IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_GIF, IMAGETYPE_WEBP])) {
				return URL_HOST_WEB . $image_old;
			}
						
			$path = '';

			$directories = explode('/', dirname($image_new));

			foreach ($directories as $directory) {
				if (!$path) {
					$path = $directory;
				} else {
					$path = $path . '/' . $directory;
				}

				if (!is_dir(DIR_PATH . $path)) {
					@mkdir(DIR_PATH . $path, 0777);
				}
			}

			if ($width_orig != $width || $height_orig != $height) {
				$image = new Imager(DIR_PATH . $image_old);
				$image->resize($width, $height, $default);
				$image->save(DIR_PATH . $image_new);
			} else {
				copy(DIR_PATH . $image_old, DIR_PATH . $image_new);
			}
		}
		
		$image_new = str_replace(' ', '%20', $image_new);  // fix bug when attach image on email (gmail.com). it is automatically changing space from " " to +
		
		return URL_HOST_WEB . $image_new;
	}
}
?>
