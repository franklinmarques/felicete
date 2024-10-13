<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Profiler extends CI_Profiler
{

    public function __construct($config = [])
    {
        $this->CI =& get_instance();

        if ($this->CI->input->ip_address() === '170.84.51.33') {

            $this->CI->load->language('profiler');

        // default all sections to display
        foreach ($this->_available_sections as $section)
        {
            if ( ! isset($config[$section]))
            {
                $this->_compile_{$section} = TRUE;
            }
        }

        $this->set_sections($config);
        } else {
            $this->CI->output->enable_profiler(false);
        }

        
        log_message('info', 'Profiler Class Initialized');
    }

}
