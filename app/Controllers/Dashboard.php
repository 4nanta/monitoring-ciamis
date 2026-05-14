<?php 

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DashboardModel;
use App\Models\PackageModel;

class Dashboard extends BaseController {
    
    public function index() {
        // 1. PINTU UTAMA: Cek Login
        if (!session()->has('role')) {
            return redirect()->to(base_url('login'))->with('error', 'Login dulu, Bro!');
        }

        $session = session();
        $role = $session->get('role'); 
        
        $model = new DashboardModel();
        $packageModel = new PackageModel();
        
        $keyword = $this->request->getGet('keyword');
        if ($keyword) {
            $packageModel->like('package_name', $keyword)->orLike('satker', $keyword);
        }

        $data['title'] = "Sistem Monitoring Ciamis - Level " . ($role == 'admin' ? 'Super Admin' : 'Bupati');
        $data['anggaran'] = $model->getAnggaranPrioritas();
        $data['metrik'] = $model->getMetrikOtomatis();
        $data['keyword'] = $keyword; 
        $data['packages'] = $packageModel->orderBy('id', 'DESC')->paginate(10, 'group1'); 
        $data['pager'] = $packageModel->pager;
        $data['breadcrumb'] = ['Dashboard' => ''];

        return view('admin/v_dashboard', $data); 
    }

    public function save() {
        // 2. PINTU SAVE: Harus Admin & Login
        if (!session()->has('role') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'))->with('error', 'Akses Ilegal!');
        }

        $packageModel = new PackageModel();
        $data = [
            'package_name' => $this->request->getPost('package_name'),
            'budget'       => $this->request->getPost('budget'),
            'severity'     => $this->request->getPost('severity'),
        ];

        $packageModel->insert($data);
        return redirect()->to(base_url('admin'))->with('success', 'Data Ditambah!');
    }

    public function update($id) {
        // 3. PINTU UPDATE: Harus Admin & Login
        if (!session()->has('role') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'))->with('error', 'Akses Ilegal!');
        }

        $packageModel = new \App\Models\PackageModel();
        $packageModel->update($id, [
            'package_name' => $this->request->getPost('package_name'),
            'budget'       => $this->request->getPost('budget'),
            'severity'     => $this->request->getPost('severity'),
        ]);

        return redirect()->to(base_url('admin'))->with('success', 'Data Diubah!');
    }

    public function delete($id) {
        // 4. PINTU DELETE: Harus Admin & Login
        if (!session()->has('role') || session()->get('role') !== 'admin') {
            return redirect()->to(base_url('login'))->with('error', 'Akses Ilegal!');
        }

        $packageModel = new \App\Models\PackageModel();
        $packageModel->delete($id);
        return redirect()->to(base_url('admin'))->with('success', 'Data Dihapus!');
    }
}