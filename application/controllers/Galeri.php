<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** URL lama /Galeri -> redirect permanen (301) ke /dokumentasi. */
class Galeri extends CI_Controller
{
	public function index()
	{
		redirect('dokumentasi', 'location', 301);
	}

	public function Detail($id = null)
	{
		redirect('dokumentasi/detail/' . (int) $id, 'location', 301);
	}
}
