<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Alias kompatibilitas URL lama: Setting/User/* dialihkan ke Admin/User/*. */
class User extends CI_Controller
{
    public function _remap($method, $params = [])
    {
        $path = $method === 'index' ? '' : '/' . implode('/', array_map('rawurlencode', array_merge([$method], $params)));
        redirect('Admin/User' . $path, 'location', 302);
    }
}
