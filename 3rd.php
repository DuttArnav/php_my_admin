<?php
        $id = $_POST['id'] ?? '';
        $email = $_POST['email'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
    if(isset($_POST['username']) && isset($_POST['password'])) 
    { echo "<script>alert('Form submitted successfully!');
        document.getElementById('id').value = '$id';
        document.getElementById('email').value = '$email';
        document.getElementById('username').value = '$username';
        document.getElementById('password').value = '$password';    
        </script>";
    
    echo "Hello $username Your Password is $password";
   
    sleep(2);

    }
?>
