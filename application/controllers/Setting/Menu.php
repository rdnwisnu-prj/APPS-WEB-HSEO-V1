<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Alias kompatibilitas URL lama: Setting/Menu/* dialihkan ke Admin/Menu/*. */
class Menu extends CI_Controller
{
    public function _remap($method, $params = [])
    {
        $path = $method === 'index' ? '' : '/' . implode('/', array_map('rawurlencode', array_merge([$method], $params)));
        redirect('Admin/Menu' . $path, 'location', 302);
    }
}
