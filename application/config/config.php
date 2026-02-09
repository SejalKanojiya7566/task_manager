<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['base_url'] = 'http://localhost/task_manager/';
$config['index_page'] = '';
$config['uri_protocol'] = 'REQUEST_URI';

$config['subclass_prefix'] = 'MY_';

$config['encryption_key'] = 'task_manager_secret_key_123';

/*
|--------------------------------------------------------------------------
| Logging
|--------------------------------------------------------------------------
*/
$config['log_threshold'] = 0;
$config['log_path'] = APPPATH.'logs/';
$config['log_file_extension'] = 'php';
$config['log_file_permissions'] = 0644;
$config['log_date_format'] = 'Y-m-d H:i:s';

/*
|--------------------------------------------------------------------------
| Session
|--------------------------------------------------------------------------
*/
$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'ci_session';
$config['sess_expiration'] = 7200;
$config['sess_save_path'] = APPPATH.'cache/sessions/';
$config['sess_match_ip'] = FALSE;
$config['sess_time_to_update'] = 300;


/*
|--------------------------------------------------------------------------
| Cookies
|--------------------------------------------------------------------------
*/
$config['cookie_prefix']    = '';
$config['cookie_domain']    = '';
$config['cookie_path']      = '/';
$config['cookie_secure']    = FALSE;
$config['cookie_httponly']  = FALSE;

$config['csrf_protection'] = FALSE;
$config['composer_autoload'] = FALSE;