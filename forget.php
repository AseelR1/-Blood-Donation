<?php
include 'template/header.php';

if(isset($_POST['register'])){
    if(isset($_POST['email'])){
        $email = mysqli_real_escape_string($conn,trim($_POST['email']));
        if(! valid_email($email)){
            $errors['email'] = 'البريد الالكتروني غير صالح';
        }else{
            $success = 'لقد تم ارسال كلمة مرور جديدة الى بريدك الالكتروني';
        }
    }
    else{
        $errors['email'] = 'حقل كلمة المرور مطلوبة';
    }
    if(empty($errors)){
        $success = 'لقد تم ارسال كلمة المرور الجديدة الى بريدك الالكتروني';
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
                <h2>الحصول على كلمة مرور جديدة</h2>
                <ol>
                    <li><a href="index.php">الصفحة الرئيسية</a></li>
                    <li>الحصول على كلمة مرور جديدة</li>
                </ol>
            </div>

        </div>
    </section><!-- End Breadcrumbs Section -->

    <section class="inner-page">
        <div class="container">
            <div class="row no-gutters" dir="rtl" style="text-align: right">
                <div class="col-lg-1"></div>
                <div class="col-lg-9" style="padding:0px;margin-right: 50px">
                    <form action="" method="post">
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
                            <label for="exampleInputPassword1" class="text-dark font-weight-bold">البريد الالكتروني</label>
                            <input type="email" name="email" class="form-control" maxlength="30" id="exampleInputPassword1" placeholder="ادخل البريد الالكتروني">
                        </div>
                        <button type="submit" class="btn btn-primary" name="register">ارسال</button>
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