<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\StudentModel;

class StudentController extends BaseController {
    public function index() {
        $data=[];
        $db = \Config\Database::connect();
        $query = $db->query("select * from mast_course order by id asc");
        $data['course'] =  $query->getResultArray();
        return view('student',$data);
    }

    public function getSubjects(){
        $html='';
        $db = \Config\Database::connect();
        $course_id = $this->request->getPost('course_id');
        $query = $db->query("select * from mast_subjects where course_id='".$course_id."' order by id asc");
       if(isset($query)){
            foreach($query->getResultArray() as $cou){
                $html .= '<option value='.$cou['course_id'].' selected>'.$cou['name'].'</option>';
            } 
        }
       return $html;
    }
    // handle add new post ajax request
    public function add() {
       // $subjects =  $this->request->getPost('subject_id');
         $student_id = $this->request->getPost('student_id');
       $data = [
            'fullname' => $this->request->getPost('fullname'),
            'birthdate' =>  date('Y-m-d',strtotime($this->request->getPost('birthdate'))),
            'course_id' => $this->request->getPost('course_id'),
            'Hobbies' => $this->request->getPost('hobbies'),
        ];
       if($student_id=='' || $student_id == NULL){
            $data['created_on'] = date('Y-m-d H:i:s');
        }
       // print_r($data);
        try {
            $status = true;
            $studentModel = new StudentModel();
            if($student_id=='' || $student_id == NULL){
                $studentModel->save($data);
                 $student_id = $studentModel->getInsertID();
                $message= 'Student added successfully';
            }else{
                 $studentModel->update($student_id, (object)$data);
                 $message="Student updated successfully";
            }
            
        }catch(\Exception $e) {
            $status=false;
            $message  ="Something went wrong";
        }
        return $this->response->setJSON( [
            'status' => true,
            'message' => $message,
            'data' => $data,
            'subject_id' => ''
        ]);
    }
    public function fetchAll() {
        $srno=0;
        $studentModel = new StudentModel();
        $students = $studentModel->select('*,mast_student.id as student_id')->join('mast_course','mast_course.id=mast_student.course_id')->findAll();
        $html = '';
        if ($students) {
            $html ='<table id="student_table" class="table table-striped" style="width:100%">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">Srno.</th>
                        <th scope="col">Name of the Student</th>
                        <th scope="col">BirthDate</th>
                        <th scope="col">Course</th>
                        <th scope="col">Subjects</th>
                        <th scope="col">Action</th>
                        </tr>
                </thead>
                <tbody>';
            foreach ($students as $row) {
                $srno++;
                $html .= '<tr>
                <th scope="row">'.$srno.'</th>
                <td>'.$row['fullname'].'</td>
                <td>'.date('d M Y',strtotime($row['birthdate'])).'</td>
                <td>'.$row['name'].'</td>
                <td></td>
                <td>
                    <a href="#" class="btn btn-success" id="view_btn'.$row['student_id'].'" onclick="view_student('.$row['student_id'].')"><i class="fa fa-eye"></i><a>
                    <a href="#" class="btn btn-info" id="edit_btn'.$row['student_id'].'" onclick="edit_student('.$row['student_id'].')"><i class="fa fa-pencil"></i><a>
                    <a href="#" class="btn btn-danger" id="delete_btn'.$row['student_id'].'" onclick="delete_student('.$row['student_id'].')"><i class="fa fa-trash"></i><a>
                </td>
                </tr>';
            }
            $html .= '</tbody>
</table>'  ;          
            return $this->response->setJSON( [
                'error' => false,
                'message' => $html
            ]);
        } else {
            return $this->response->setJSON([
                'error' => false,
                'message' => '<div class="text-secondary text-center fw-bold my-5">No data found!</div>'
            ]);
        }
    }

    public function edit($id) {
        $studentModel = new StudentModel();
        $student = $studentModel->find($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => $student
        ]);
    }
    public function delete($id = null) {
        $studentModel = new StudentModel();
        $student = $studentModel->find($id);
        $studentModel->delete($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => 'Successfully deleted!'
        ]);
    }
    public function detail($id = null) {
        $studentModel = new StudentModel();
        $student = $studentModel->select('*,mast_student.id as student_id')->join('mast_course','mast_course.id=mast_student.course_id')->find($id);
        $result =[
            'fullname' => $student['fullname'],
            'birthdate' => date('d M y', strtotime($student['birthdate'])),
            'hobbies' => $student['Hobbies'],
            'courses' => $student['name'],
            'subjects' => ''
        ];
       return $this->response->setJSON([
            'error' => false,
            'message' => $result
        ]);
    }
}