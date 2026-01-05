<?php
include 'template/header.php';
if(!isset($_SESSION['type'])){
    header('location:index.php');
    exit();
}
$table = $_SESSION['type'];
$id = $_SESSION['user_id'];

if(isset($_POST['register'])){
    $errors = array();
    $fields = array('كلمة المرور الجديدة'=>'new_password','تأكيد كلمة المرور'=>'conf_password','كلمة المرور'=>'password');
    foreach ($fields as $key=>$field){
        if(!isset($_POST[$field]) || empty(trim($_POST[$field]))){
            $errors[$field] = " حقل $key الزامي";
        }
    }

    $password_conf = mysqli_real_escape_string($conn,trim($_POST['conf_password']));
    $password = mysqli_real_escape_string($conn,trim($_POST['new_password']));
    if (isset($_POST['new_password']) && !empty($_POST['new_password'])) {
        if (strlen($password) < 6) {
            $errors['new_password'] = 'كلمة المرور يجب ان لا تقل عن 6 حروف';
        }
    }

    if(empty($errors)){
        if($password != $password_conf){
            $errors['pass'] = "كلمة المرور غير متطابقة";
        }
    }

    $old_pass = mysqli_real_escape_string($conn,trim($_POST['password']));
    if(!empty($old_pass)) {
        $sqlCheck = "select * from `$table` WHERE password='$old_pass' and id=$id";
        $resultC = $conn->query($sqlCheck);
        if ($resultC->num_rows <= 0) {
            $errors['old'] = 'يرجى التحقق من كلمة المرور القديمة';
        }
    }
    if(empty($errors)){
        $sql = "UPDATE  `$table` set 
            `password`='$password' Where id=$id
            ";
        if ($conn->query($sql) == TRUE) {
            $success = 'تم تعديل كلمة المرور بنجاح';
        }else{
            echo $conn->error.'<br>';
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
                <h2>نعديل كلمة المرور</h2>
                <ol>
                    <li><a href="index.php">الصفحة الرئيسية</a></li>
                    <li>نعديل كلمة المرور</li>
                </ol>
            </div>

        </div>
    </section><!-- End Breadcrumbs Section -->

    <section class="inner-page">
        <div class="container">
            <div class="row no-gutters" dir="rtl" style="text-align: right">
                <?php include "template/sidebar.php"; ?>
                <div class="col-lg-9" style="padding:15px;background: #f8f6f5;margin-right: 50px">
                    <form role="form" action="" method="post">

                        <div class="card-body">
                            <?php
                            if(isset($errors)){
                                foreach ($errors as $error){ ?>
                                    <div class="alert alert-danger">
                                        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                        <strong>خطأ!</strong> <?php echo $error; ?>
                                    </div>
                                <?php    }
                            }
                            ?>
                            <?php
                            if(isset($success)){
                                ?>
                                <div class="alert alert-success">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>صحيح!</strong> <?php echo $success; ?>
                                </div>
                                <?php
                            }
                            ?>
                            <div class="form-group">
                                <label for="inputEmail">كلمة المرور</label>
                                <input maxlength="20" class="form-control form-control-lg validate[required]"
                                       data-parsley-trigger="change" type="password" name="password"
                                       value="" autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="inputEmail">كلمة المرور الجديدة</label>
                                <input maxlength="20" class="form-control form-control-lg validate[required,minSize[6],maxSize[15]"
                                       data-parsley-trigger="change" type="password" name="new_password"
                                       value="" autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label for="inputEmail">تأكيد كلمة المرور الجديدة</label>
                                <input maxlength="20" class="form-control form-control-lg validate[required,minSize[6],maxSize[15]"
                                       data-parsley-trigger="change" type="password" name="conf_password"
                                       value="" autocomplete="off">
                            </div>

                        </div>

                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" name="register" class="btn btn-primary">تعديل</button>
                        </div>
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