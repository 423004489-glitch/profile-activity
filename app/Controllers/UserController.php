<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class UserController extends BaseController
{
   public function index()
    {
        $model = new UserModel();
        
        $keyword = $this->request->getVar('search');

        if (!empty($keyword)) {
            $model->like('name', $keyword);
        }

        $data = [
            // Changed from 5 to 1 to show each picture on its own page!
            'users'   => $model->paginate(1), 
            'pager'   => $model->pager,
            'keyword' => $keyword
        ];

        return view('user_profile', $data);
    }

    public function upload()
    {
        // 1. Validate file is an image, check MIME type and size (Max 2MB)
        $validationRule = [
            'avatar' => [
                'label' => 'Profile Picture',
                'rules' => [
                    'uploaded[avatar]',
                    'is_image[avatar]',
                    'mime_in[avatar,image/jpg,image/jpeg,image/png,image/webp]',
                    'max_size[avatar,2048]', 
                ],
            ],
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $img = $this->request->getFile('avatar');

        if ($img->isValid() && ! $img->hasMoved()) {
            // 2. Move to public/uploads/ with a safe, random name
            $newName = $img->getRandomName();
            $img->move(FCPATH . 'uploads', $newName);

            // 3. Store path in database
            $model = new UserModel();
            $model->save([
                'name'   => 'User_' . rand(1000, 9999), // Dummy name generator
                'avatar' => 'uploads/' . $newName       // Relative path for easy rendering
            ]);

            return redirect()->to('/user')->with('success', 'Profile picture uploaded successfully!');
        }

        return redirect()->back()->with('error', 'File upload failed.');
    }
}