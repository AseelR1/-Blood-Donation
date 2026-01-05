<?php
include 'template/header.php';
if(!isset($_SESSION['type']) || ($_SESSION['type'] !='donor')){
    header('location:index.php');
    exit();
}
$table = $_SESSION['type'];
$id = $_SESSION['user_id'];
if (isset($_POST['register'])) {
    $table = 'donor';
    $errors = array();
    $fields = array(' الإسم الاول' => 'fname',' الإسم الثاني' => 'mname','الاسم الاخير' => 'lname',
        'الهاتف' => 'mobile', 'البريد الالكتروني' => 'email', 'اسم المستخدم' => 'username',
        'الامراض'=>'diseases', 'تاريخ الميلاد'=>'birthdate','العنوان'=>'address',
        'فصيلة الدم'=>'bloodtype','الجنس'=>'gender');
    foreach ($fields as $key => $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            $errors[$field] = " حقل $key الزامي";
        }
    }

    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $diseases = mysqli_real_escape_string($conn, trim($_POST['diseases']));
    $blood_type = mysqli_real_escape_string($conn, trim($_POST['bloodtype']));
    $gender = mysqli_real_escape_string($conn, trim($_POST['gender']));

    $dateNow = date('Y-m-d');
    if(isset($_POST['birthdate']) && !empty(trim($_POST['birthdate']))){
        $birthdate = mysqli_real_escape_string($conn, trim($_POST['birthdate']));
        $checkDateArr = explode('-',$birthdate);
        if(count($checkDateArr) != 3){
            $errors['birthDate'] = 'يرجى التحقق من تاريخ الميلاد';
        }else{
            if(!checkdate($checkDateArr[1],$checkDateArr[2],$checkDateArr[0])){
                $errors['birthDate'] = 'يرجى التحقق من تاريخ الميلاد';
            }else{
                if($dateNow <= $birthdate){
                    $errors['birthDate'] = 'يرجى التحقق من تاريخ الميلاد';
                }
            }
        }
        //var_dump(checkdate(2,28,1991));
    }


    if (isset($_POST['fname']) && !empty(trim($_POST['fname']))) {
        $fname = mysqli_real_escape_string($conn, trim($_POST['fname']));
        if (strlen($fname) > 30) {
            $errors['fname'] = 'الاسم يجب ان لايزيد عن 30 حرف';
        } elseif (!valid_name($fname)) {
            $errors['fname'] = 'الاسم يجب ان يحتوي على احرف عربية او انجليزية فقط';
        }
    }
    if (isset($_POST['mname']) && !empty(trim($_POST['mname']))) {
        $mname = mysqli_real_escape_string($conn, trim($_POST['mname']));
        if (strlen($mname) > 30) {
            $errors['mname'] = 'الاسم يجب ان لايزيد عن 30 حرف';
        } elseif (!valid_name($mname)) {
            $errors['mname'] = 'الاسم يجب ان يحتوي على احرف عربية او انجليزية فقط';
        }
    }
    if (isset($_POST['lname']) && !empty(trim($_POST['lname']))) {
        $lname = mysqli_real_escape_string($conn, trim($_POST['lname']));
        if (strlen($lname) > 30) {
            $errors['lname'] = 'الاسم يجب ان لايزيد عن 30 حرف';
        } elseif (!valid_name($lname)) {
            $errors['lname'] = 'الاسم يجب ان يحتوي على احرف عربية او انجليزية فقط';
        }
    }

//check mobile
    if(isset($_POST['mobile']) && !empty(trim($_POST['mobile']))){
        $mobile = mysqli_real_escape_string($conn,trim($_POST['mobile']));
        if(! check_mobile($mobile)){
            $errors['mobile'] = 'رقم الهاتف يجب يحتوي على ارقام فقط';
        }elseif(strlen($mobile) != 10){
            $errors['mobile'] = 'رقم الهاتف يجب يحتوي على 10 خانات فقط';
        }elseif(! check_mobile_exist($mobile,$table,$id)){
            $errors['mobile'] = 'رقم الهاتف موجود مسبقا';
        }
    }

    //validation email
    if(isset($_POST['email']) && !empty(trim($_POST['email']))){
        $email = mysqli_real_escape_string($conn,trim($_POST['email']));
        if(! check_email_exist($email,$table,$id)){
            $errors['email'] = 'البريد الالكتروني موجود مسبقا';
        }elseif(! valid_email($email)){
            $errors['email'] = 'البريد الالكتروني غير صالح';
        }
    }

    //check if exist
    if(isset($_POST['username']) && !empty(trim($_POST['username']))){
        $username = mysqli_real_escape_string($conn,trim($_POST['username']));
        if(! check_user_exist($username,$table,$id)){
            $errors['username'] = 'اسم المستخدم موجود مسبقا';
        }elseif ((strlen($username) < 4)  || (strlen($username) > 15)){
            $errors['username'] = 'اسم المستخدم يجب ان لايقل عن 4 حروف وان لايزيد عن 15 حرف';
        }elseif (! valid_name_english($username)){
            $errors['username'] = '  اسم المستخدم يجب ان يحتوي على احرف وارقام فقط(a-z)';
        }
    }




    if (empty($errors)) {
        $sql = "
        UPDATE `$table` SET `fname`='$fname', `mname`='$mname', `lname`='$lname', `mobile`='$mobile', 
        `email`='$email', `gender`='$gender', `birthdate`='$birthdate', `address`='$address', 
        `bloodtype`='$blood_type', `diseases`='$diseases', `username`='$username' 
        WHERE id = $id";
        if ($conn->query($sql) == TRUE) {
            $success = 'تم تعديل كلمة المرور بنجاح';
        } else {
            echo $conn->error . '<br>';
            echo $sql;
        }
    }
}

?>

    <body>

<?php
include 'template/navbar_out.php';
?>

<main id="main">

    <!-- ======= Breadcrumbs Section ======= -->
    <section class="breadcrumbs">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center" dir="rtl">
                <h2>الملف الشخصي</h2>
                <ol>
                    <li><a href="index.php">الصفحة الرئيسية</a></li>
                    <li>الملف الشخصي</li>
                </ol>
            </div>

        </div>
    </section><!-- End Breadcrumbs Section -->

    <section class="inner-page">
        <div class="container">
            <div class="row no-gutters" dir="rtl" style="text-align: right">
                <?php include "template/sidebar.php"; ?>
                <div class="col-lg-9" style="padding:15px;background: #f8f6f5;margin-right: 50px">
                    <form action="" method="post" enctype="multipart/form-data">
                        <?php
                        if(isset($errors)){
                            foreach ($errors as $error){ ?>
                                <div class="alert alert-danger">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>خطأ!</strong> <?php echo $error; ?>
                                </div>
                            <?php    }
                        }

                        if(isset($success)){
                            ?>
                        <div class="alert alert-success">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                            <strong>صحيح!</strong> <?php echo $success; ?>
                        </div>
                        <?php
                        }

                        $id = $_SESSION['user_id'];
                        $sql = "select * from donor where id = $id";
                        $result = $conn->query($sql);
                        if($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                        ?>
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>الاسم الاول</label>
                                    <input type="text" class="form-control" maxlength="30" value="<?php if(isset($_POST['fname'])){ echo $_POST['fname'];}else{echo $row['fname'];}?>" name="fname"  aria-describedby="emailHelp" >
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label>الاسم الثاني</label>
                                    <input type="text" class="form-control" maxlength="30" value="<?php if(isset($_POST['mname'])){ echo $_POST['mname'];}else{echo $row['mname'];} ?>" name="mname"  aria-describedby="emailHelp" >
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label>الاسم الاخير</label>
                                    <input type="text" class="form-control" maxlength="30" value="<?php if(isset($_POST['lname'])){ echo $_POST['lname'];}else{echo $row['lname'];} ?>" name="lname"  aria-describedby="emailHelp" >
                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label >الهاتف</label>
                                    <input type="number" class="form-control" maxlength="10" value="<?php if(isset($_POST['mobile'])){ echo $_POST['mobile'];}else{echo $row['mobile'];} ?>" name="mobile"  aria-describedby="emailHelp" >
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label >العنوان</label>
                                    <input type="text"   maxlength="100" value="<?php if(isset($_POST['address'])){ echo $_POST['address'];}else{echo $row['address'];} ?>" name="address" class="form-control"  aria-describedby="emailHelp" >
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label >الجنس</label>
                                    <select name="gender" class="form-control">
                                        <option value=""> -- اختيار الجنس -- </option>
                                        <option value="male" <?php if(isset($_POST['gender'])){
                                            if($_POST['gender'] == 'male'){
                                                echo ' selected';
                                            }
                                        }else{
                                            if($row['gender'] == 'male'){
                                                echo ' selected';
                                            }
                                        }?> > ذكر </option>
                                        <option value="female"
                                            <?php if(isset($_POST['gender'])){
                                                if($_POST['gender'] == 'female'){
                                                    echo ' selected';
                                                }
                                            }else{
                                                if($row['gender'] == 'female'){
                                                    echo ' selected';
                                                }
                                            }?>
                                        > انثى </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label >تاريخ االميلاد</label>
                                    <input type="date"   maxlength="100" value="<?php if(isset($_POST['birthdate'])){ echo $_POST['birthdate'];}else{echo $row['birthdate'];} ?>" name="birthdate" class="form-control"  aria-describedby="emailHelp" >
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label >فصيلة الدم</label>
                                    <select name="bloodtype" class="form-control">
                                        <option value=""> -- اختيار فصيلة الدم -- </option>
                                        <?php
                                        $bloodType = blood_type();
                                        foreach ($bloodType as $type){
                                            ?>
                                            <option value="<?php echo $type; ?>" <?php if(isset($_POST['bloodtype'])){
                                                if($_POST['bloodtype'] == $type){
                                                    echo ' selected';
                                                }
                                            }else{
                                                if($row['bloodtype'] == $type){
                                                    echo ' selected';
                                                }
                                            }?> > <?php echo $type; ?>  </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label >الامراض</label>
                                    <input type="text"   maxlength="100" value="<?php if(isset($_POST['diseases'])){ echo $_POST['diseases'];}else{echo $row['diseases'];} ?>" name="diseases" class="form-control"  aria-describedby="emailHelp" >
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label >البريد الالكتروني</label>
                                    <input type="email" maxlength="100" value="<?php if(isset($_POST['email'])){ echo $_POST['email'];}else{echo $row['email'];} ?>" name="email" class="form-control"  aria-describedby="emailHelp">
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label >اسم المسخدم</label>
                                    <input type="text" maxlength="20" name="username" value="<?php if(isset($_POST['username'])){ echo $_POST['username'];}else{echo $row['username'];} ?>" class="form-control"  aria-describedby="emailHelp">
                                </div>
                            </div>
                        </div>
                                <?php }} ?>
                        <button type="submit" class="btn btn-primary" name="register">تعديل</button>
                    </form>
                </div>

            </div>
        </div>
    </section>

</main><!-- End #main -->

<!-- ======= Footer ======= -->
<?php
include 'template/footer.php'
?>