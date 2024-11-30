<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet" />
  <link re1l="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.css" />
  <link re1l="stylesheet" href="https://cdn.datatables.net/3.3.7/css/dataTables.bootstrap5.css" />
 
  <style type="text/css">
    .multiselect-container {
        width: 100% !important;
    }
    .modal-backdrop{
        opacity:0.5 !important;
    }
    #student_table tbody tr {
      display: none;
    }
    .pagination {
      text-align: center;
    display: inline-block;
  }

  .pagination a {
    color: black;
    float: left;
    padding: 8px 16px;
    text-decoration: none;
    transition: background-color .3s;
    border: 1px solid #ddd;
    margin: 0 4px;
  }

  .pagination a.active {
    background-color: #ff0000;
    color: white;
    border: 1px solid #ff0000;
  }

  .pagination a:hover:not(.active) {background-color: #ddd;}
</style>
</head>

<body>
  <div class="container">
  
    <div class="row">
      <div class="col-lg-12">
      <div class = "page-header"><h1 class="text-primary "><strong>Student Information</strong></h1></div>
        <form action="#" method="POST" enctype="multipart/form-data" name="student_form" id="student_form">
          <div class="form-row">
            <div class="form-group col-md-4">
              <label for="sname">Full Name :</label>
              <input type="hidden" id="student_id" class="form-control" name="student_id" value="">
              <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Name" required>
            </div>
            <div class="form-group col-md-4">
              <label for="birthdate">Birth date : </label>
              <input type="date" name="birthdate" id="birthdate" class="form-control" placeholder="Birth date" required>
            </div>
            <div class="form-group col-md-4">
              <label for="course_id">Applying For : </label>
              <select id="course_id" class="form-control" id="course_id" name="course_id" required onchange="getSubjects()" required>
                <option selected>Select Course</option>
                <?php
                if (isset($course)) {
                  foreach ($course as $cou) {
                    echo '<option value=' . $cou['id'] . '>' . $cou['name'] . '</option>';
                  }
                } ?>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <label for="subject_id">Subject Offered : </label>
              <select id="subject_id" class="" name="subject_id[]" multiple="multiple" required>
              </select>
            </div>
            <div class="form-group col-md-8">
              <label for="hobbies">Hobbies : </label>
              <textarea name="hobbies" id="hobbies" class="form-control" rows="4" placeholder="Hobbies" required></textarea>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <button type="submit" id="save_btn" class="btn btn-primary">Save</button>
              <button type="button" id="clear_btn"  class="btn btn-secondary">Clear</button>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>
  
  <div class="modal" id="view_modal"  tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
          <h3 class="modal-title"><strong>Student Details</strong></h3>
        </div>
        <div class="modal-body">
          <p><strong>Full name : </strong><span id="d_fullname" class></span></p>
          <p><strong>Birhdate : </strong><span id="d_birthdate"></span></p>
          <p><strong>Courses : </strong><span id="d_course"></span></p>
          <p><strong>Subject Choosen : </strong><span id="d_subjects"></span></p>
          <p><strong>Hobbies: </strong><span id="d_hobbies"></span></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="row" id="show_students">
        </div>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.1/jquery.validate.min.js"></script>
  <!--<script src="<?= base_url('/assets/form_validation.js')?>"></script>-->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.7/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.1.7/js/dataTables.bootstrap5.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-sweetalert/1.0.1/sweetalert.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <script>
    function getSubjects() {
      var course_id = $('#course_id').val();
      $.ajax({
        url: '<?= base_url('student/getSubjects') ?>',
        method: 'post',
        data: {
          'course_id': course_id
        },
        success: function(response) {
          $('#subject_id').empty().append(response);
          $('#subject_id').multiselect('rebuild');
        }
      });
    }

    function edit_student(id) {
      $('#delete_btn'+id).css('display','none')
      $.ajax({
        url: '<?= base_url('student/edit/') ?>/' + id,
        method: 'get',
        success: function(response) {
          debugger
          $("#save_btn").text("Update");
          $("#student_id").val(response.message.id);
          $("#fullname").val(response.message.fullname);
          $("#birthdate").val(response.message.birthdate);
          $("#course_id").val(response.message.course_id);
          getSubjects();
          $("#hobbies").val(response.message.Hobbies);
        }
      });
    }
    function delete_student(id) {
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: '<?= base_url('student/delete/') ?>/' + id,
            method: 'get',
            success: function(response) {
              Swal.fire(
                'Deleted!',
                response.message,
                'success'
              )
              fetchAllStudent();
            }
          });
        }
      });
    }
    function view_student(id){
      debugger
      $('#view_modal').modal('show');
        $.ajax({
          url: '<?= base_url('student/detail/') ?>/' + id,
          method: 'get',
          dataType: 'json',
          success: function(response) {
            debugger;
            $("#d_fullname").text(response.message.fullname);
            $("#d_birthdate").text(response.message.birthdate);
            $("#d_course").text(response.message.courses);
            $("#d_hobbies").text(response.message.hobbies);
          }
        });
    }
    function fetchAllStudent() {
        $.ajax({
          url: '<?= base_url('student/fetch') ?>',
          method: 'get',
          async:false,
          success: function(response) {
            $("#show_students").html(response.message);
            $('#student_table').after('<div id="nav" class="pagination"></div>');
            var rowsShown = 6;
            var rowsTotal = $('#student_table tbody tr').length;
            var numPages = rowsTotal/rowsShown;
            for(i = 0;i < numPages;i++) {
                var pageNum = i + 1;
                $('#nav').append('<a href="#" rel="'+i+'">'+pageNum+'</a> ');
            }
            $('#student_table tbody tr').hide();
            $('#student_table tbody tr').slice(0, rowsShown).show();
            $('#nav a:first').addClass('active');
            $('#nav a').bind('click', function(){

                $('#nav a').removeClass('active');
                $(this).addClass('active');
                var currPage = $(this).attr('rel');
                var startItem = currPage * rowsShown;
                var endItem = startItem + rowsShown;
                $('#student_table tbody tr').css('opacity','0.0').hide().slice(startItem, endItem).
                css('display','table-row').animate({opacity:1}, 300);
            });
          }
        });
      }
    $(function() {
      fetchAllStudent();
      //$('#student_table').dataTable();
      //simple  Pagination because datatable does not working
    //end of pagination 
      $('#subject_id').multiselect( {
        buttonWidth: '350px',
        includeSelectAllOption: true
      });
      $("#clear_btn").click(function (e) {
        e.preventDefault();
        $("#student_form")[0].reset()
      });
      $("#student_form").submit(function(e) {
       // debugger;
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
          url: '<?= base_url('student/add') ?>',
          method: 'post',
          data: formData,
          dataType: 'json',
          async:false,
          contentType: false,
            cache: false,
            processData: false,
          beforeSend: function() {
            $("#save_btn").prop('disabled', true);
            $("#save_btn").text("Please wait...");
          },
          success: function(response) {
            debugger
            if (response.status) {
              toastr.success(response.message);
            } else {
              toastr.error(response.message);
            }
            fetchAllStudent();
          },
          complete: function() {
            $("#save_btn").prop('disabled', false);
            $("#save_btn").text("Save");
            $("#student_form")[0].reset()
          }
        });
      });
    });
  </script>

</body>

</html>