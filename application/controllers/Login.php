<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper(array('form', 'url', 'result'));
        $this->load->library('form_validation');
        $this->load->model('Login_Model');
        $this->load->helper('security');
        $this->load->library(array('session'));
    }

    public function index()
    {

        $this->load->model("Model_home");
        $data['gussing'] = $this->Model_home->getluckynumber();
        //$this->load->model('Model_home');
        $data['gussing'] = $this->Model_home->getnotice();
        $data["fetch_data"] = $this->Model_home->fetch_data();
        //echo'data migration in progress ..............';
        $this->load->view('home/header', $data);
        $this->load->view('home/index', $data);
        $this->load->view('home/footer', $data);
    }

    public function customerLogin()
    {

        $this->form_validation->set_rules('userName', 'userName', 'trim|required|min_length[3]|max_length[25]');
        $this->form_validation->set_rules('passWord', 'passWord', 'trim|required|min_length[3]|max_length[25]');
        $data = [];
        if ($this->form_validation->run() != FALSE) {

            $userName = $this->input->post('userName');

            $passWord = $this->input->post('passWord');

            $result = $this->Login_Model->userAuthentication($userName, $passWord);
            if ($result === true) {
                $data['messagesuccess'] = 'successfully logged In';

                $userdata = $this->Login_Model->userData($userName);

                foreach ($userdata->result() as $row) {
                    $username = $row->username;
                    $userId = $row->id;
                }
                $levelData = $this->Login_Model->checkAccessLevel($userId);

                if ($levelData == 1 or $levelData == 2 or $levelData == 3 or $levelData == 4 or $levelData == 7) {
                    $newdata = array(
                        'username'  => $username,
                        'userid' => $userId,
                        "customer_logged_in" => TRUE,
                        "access_level" => $levelData
                    );

                    $this->session->set_userdata($newdata);
                    redirect('Admin/index');
                } else {
                    $data['messagedanger'] = 'something wrong contact admin';
                }
            } else {
                $data['messagedanger'] = $result;
            }
        }

        $this->load->view('login', $data);
    }


    public function logOut()
    {
        $array_items = array('username', 'userid', 'customer_logged_in', 'access_level');

        $this->session->unset_userdata($array_items);

        $this->session->sess_destroy();
        //$this->index();
        redirect('Login/index');
    }

    private $api_user = 'admin';
    private $api_pass = '$8jBS_K!£r1g>$mwkX;=O7t&)#6';

    public function post_result()
    {
        date_default_timezone_set("Asia/Kolkata");

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->send_response(false, 'Invalid request method. Only POST allowed.', null, 405);
        }
        if (!$this->check_basic_auth()) {
            return $this->send_response(false, 'Unauthorized. Invalid credentials.', null, 401);
        }
        $json = $this->input->raw_input_stream;
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE || empty($data)) {
            return $this->send_response(false, 'Invalid or empty JSON input.', null, 400);
        }

        $this->load->model('Bazar_Model');

        $bazar_code  = isset($data['bazar_code']) ? trim($data['bazar_code']) : '';
        $bazar_temp = $this->Bazar_Model->getBazarByCode($bazar_code);
        if ($bazar_temp->num_rows() <= 0) {
            return $this->send_response(false, 'No game found with given bazar code.', null, 404);
        }
        $bazar_data = $bazar_temp->row();
        $bazar_id = $bazar_data->id;

        $category = strtolower(isset($data['category']) ? trim($data['category']) : '');
        if (!in_array($category, ['open', 'close'])) {
            $this->send_response(false, 'Category must be Open or Close.', null, 412);
        }
        $dateStr = isset($data['date']) ? trim($data['date']) : '';
        $date = $this->parse_date($dateStr);
        if (!$date) {
            $this->send_response(false, 'Invalid date. Please provide date with format: "yyyy-MM-dd".', null, 412);
        }
        $panna = isset($data['panna']) ? trim($data['panna']) : '';
        if (empty($panna)) {
            $this->send_response(false, 'Result panna is missing in payload.', null, 412);
        }
        if (!ctype_digit($panna)) {
            $this->send_response(false, 'Result panna must contain all numbers.', null, 412);
        }
        if (strlen($panna) != 3) {
            $this->send_response(false, 'Result panna must be 3 digits.', null, 412);
        }
        $digits = str_split($panna);
        $sum = array_sum($digits);
        $aakda = substr($sum, -1);

        $this->load->model('Result_Model');

        $after =  date("Y/m/d H:i:s", strtotime("+30 minutes"));
        $num = strtotime($date);
        $num = strtotime("+1 day", $num);
        $date2 = date('y-m-d', $num);
        $time = "10:00:00";

        $date1 = date('Y-m-d H:i:s', strtotime("$date2 $time"));

        $resultData = array(
            'bazar_id' => $bazar_id,
            'result_type' => $category,
            'result_pana' => $panna,
            'result_AAkda' => $aakda,
            'result_date' => $date,
            'after_time' => $after,
            'showtime' => $date1,
            'createdby' => 'starwwin-api',
        );

        $exists = $this->db
            ->where('bazar_id', $bazar_id)
            ->where('result_type', $category)
            ->where('result_date', $date)
            ->get('game_result')
            ->row();
        if ($exists) {
            return $this->send_response(false, 'Result already exists for this bazar, category, and date.', null, 409);
        }

        $this->db->trans_start(); // Start transaction

        // 1. Update ticket result
        $this->Result_Model->updateTicketResult($date, $bazar_id, $category, $panna, $aakda);

        // 2. Insert into game_result
        $this->db->insert('game_result', $resultData);

        // 3. Update current bazar visibility
        $this->db->where('id', $bazar_id);
        $this->db->update('game_bazar', ['visiability' => 1]);

        // 4. Update other bazars visibility
        $this->db->where('id !=', $bazar_id);
        $this->db->update('game_bazar', ['visiability' => 0]);

        $this->db->trans_complete(); // Complete transaction

        // Check transaction status
        if ($this->db->trans_status() === FALSE) {
            // Something went wrong, rollback done automatically
            return $this->send_response(false, 'Failed to declare result. Transaction rolled back.', null, 500);
        } else {
            // All good
            return $this->send_response(true, 'Result declared successfully.', null, 200);
        }
    }

    private function parse_date($dateStr)
    {
        $d = DateTime::createFromFormat('Y-m-d', $dateStr);
        return ($d && $d->format('Y-m-d') === $dateStr) ? $d->format('Y-m-d') : false;
    }

    private function check_basic_auth()
    {
        if (!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW'])) {
            return false;
        }

        $user = $_SERVER['PHP_AUTH_USER'];
        $pass = $_SERVER['PHP_AUTH_PW'];

        return ($user === $this->api_user && $pass === $this->api_pass);
    }

    private function send_response($status, $message, $data = null, $http_code = 200)
    {
        // --- Set CORS headers ---
        header('Access-Control-Allow-Origin: *'); // or specific domain
        header('Access-Control-Allow-Methods: POST');
        header('Access-Control-Allow-Headers: Authorization, Content-Type');
        header('Content-Type: application/json; charset=utf-8');

        $this->output
            ->set_status_header($http_code)
            ->set_output(json_encode([
                'status'  => $status,
                'message' => $message,
                'code'    => $http_code,
                'data'    => $data
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE))
            ->_display();
        exit;
    }
}
