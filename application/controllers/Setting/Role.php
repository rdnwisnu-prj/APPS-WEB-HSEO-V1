<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Alias kompatibilitas URL lama: Setting/Role/* dialihkan ke Admin/Role/*. */
class Role extends CI_Controller
{
    public function _remap($method, $params = [])
    {
        $path = $method === 'index' ? '' : '/' . implode('/', array_map('rawurlencode', array_merge([$method], $params)));
        redirect('Admin/Role' . $path, 'location', 302);
    }
}
