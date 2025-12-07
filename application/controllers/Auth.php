<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function index(){
        $this->load->view('register');
    }

    public function home() {
        $token = $_COOKIE['jwt_token'] ?? null;
        if (!$token) {
            redirect('auth/login_view');
            return;
        }

        $data['success'] = $this->session->flashdata('success'); 
        $this->load->view('home', $data); 
    }

    public function register(){
        $this->load->view('register');
    }
    
    public function registerUser() {
        $data = array(
            'name'     => $this->input->post('username'),
            'email'    => $this->input->post('email'),
            'password' => $this->input->post('password')
        );

        $jsonData = json_encode($data);

        $ch = curl_init('http://localhost:7772/api/auth/register'); 
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if (!empty($result['success']) && $result['success'] == true) {
            $this->session->set_flashdata('success', 'Registration successful, please login'); 
            redirect('auth/login_view'); // redirect instead of load->view
        } else {
            $data['error'] = "Registration Failed: " . ($result['message'] ?? 'Unknown error');
            $this->load->view('register', $data);
        }
    }

    public function login_view(){
        $this->load->view('login');
    }

    public function loginUser() {
        $data = array(
            'email' => $this->input->post('email'),
            'password' => $this->input->post('password')
        );

        $jsonData = json_encode($data);

        $ch = curl_init('http://localhost:7772/api/auth/login');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if (!empty($result['success']) && $result['success'] == true) {
            $this->session->set_userdata('username', $result['username']);
            setcookie("jwt_token", $result['token'], time() + (7 * 24 * 60 * 60));

            $this->session->set_flashdata('success', 'Login successful'); 
            redirect('auth/home');
        } else {
            $this->session->set_flashdata('error', 'Invalid email or password');
            redirect('auth/login_view');
        }
    }

    public function logout() {
        setcookie("jwt_token", '', time() - 3600); // expire cookie
        $this->session->unset_userdata('jwt_token');

        $this->session->set_flashdata('success', 'You have been logged out successfully'); 
        redirect('auth/login_view');
    }
}