<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * dateFormat
 *
 * Converte YYYY-MM-DD para DD/MM/YYYY
 *
 * @access    public
 * @param string    datestr
 * @return    string|null|false
 */
if (!function_exists('file_url')) {

	/**
	 * Base URL
	 *
	 * Create a local URL based on your basepath.
	 * Segments can be passed in as a string or an array, same as site_url
	 * or a URL to a file can be passed in, e.g. to an image file.
	 *
	 * @param	string	$uri
	 * @param	string	$protocol
	 * @return	string
	 */
	function file_url($uri = '', $protocol = NULL)
	{
		return get_instance()->config->base_url('arquivos/' . $uri, $protocol);
	}

}
