<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Fix_sql_mode
{
    public function fix_mysql_mode()
    {
        $CI =& get_instance();
        
        // Load database if not already loaded
        if (!isset($CI->db)) {
            $CI->load->database();
        }
        
        // Remove ONLY_FULL_GROUP_BY from SQL mode
        $CI->db->query("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
        
        log_message('info', 'SQL mode fixed: ONLY_FULL_GROUP_BY removed');
    }
}
