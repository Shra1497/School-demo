$(function() {
    $("form[name='student_form']").validate({
      rules: {
            fullname: "required",
            birthdate: "required",
            course_id: "required",
            subject_id: "required"
        },
      
      messages: {
        fullname: "Please enter your fullname",
        birthdate: "Please enter your birthdate",
        course_id: "Please select course",
        subject_id: "Please select subject"
      }
    });
  });