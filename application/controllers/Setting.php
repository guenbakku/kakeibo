<?php

class Setting extends MY_Controller
{
    public function index()
    {
        $view_data['title'] = 'Thay đổi thiết đặt';
        $view_data['url'] = [
            'back' => base_url(),
        ];
        $this->template->write_view('MAIN', 'setting/menu', $view_data);
        $this->template->render();
    }
}
