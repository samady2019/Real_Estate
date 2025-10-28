<?php
include 'admin/action/db/db.php';
include('_config_inc.php');
$BASE_URL = BASE_URL;
$BASE_PATH = BASE_PATH;
$db = new Db();
$lang = 'EN';
$mid = '0';
if (isset($_GET['lang'])) {
    $lang = $_GET['lang'];
}
if (isset($_GET['mid'])) {
    $mid = $_GET['mid'];
}
// echo $lang;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KAMPU</title>
    <link rel="shortcut icon" type="x-icon" href="home/img/18.png">
    <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/home/css/style.css">
    <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/home/css/swiper.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <a href="https://t.me/Samady168" target="_blank"><button id="btnTelegram"><i class="fa-brands fa-telegram"></i></button></a>
    <button id="topBtn"><i class="fa-solid fa-arrow-up"></i></button>
    <!-- meun bar -->
    <?php
    if ($lang == "KH") {
        include($BASE_PATH . 'home/file/menu_kh.php');
    } else {
        include($BASE_PATH . 'home/file/menu.php');
    }
    // left-menu
    include($BASE_PATH . 'home/file/left-menu.php');

    if ($mid == "category") {
        // category-container
        include($BASE_PATH . 'home/file/category.php');
        // our project
        include($BASE_PATH . 'home/file/our-project.php');
    } elseif ($mid == "news") {
        include($BASE_PATH . 'home/file/news.php');
    } elseif ($mid == "about") {
        include($BASE_PATH . 'home/file/about.php');
    } elseif ($mid == "contact") {
        include($BASE_PATH . 'home/file/contact.php');
    } else {
        // slide-container
        include($BASE_PATH . 'home/file/slide.php');
        // category-container
        include($BASE_PATH . 'home/file/category.php');
        // our project
        include($BASE_PATH . 'home/file/our-project.php');
        // about us
        include($BASE_PATH . 'home/file/about.php');
        // news-container
        include($BASE_PATH . 'home/file/news.php');
        // contact-container
        include($BASE_PATH . 'home/file/contact.php');
    }
    //footer
    include($BASE_PATH . 'home/file/footer.php');
    ?>
</body>
<script>
    var lang = "<?php echo $lang; ?>";
</script>
<script>
    $(document).ready(function() {
        var body = $('body');
        var popup = "<div class='popup'></div>";
        var dataBox = $('.data');
        //topBtn
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('#topBtn').fadeIn();
            } else {
                $('#topBtn').fadeOut();
            }
        });
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('#btnTelegram').fadeIn();
            } else {
                $('#btnTelegram').fadeOut();
            }
        });
        $('#topBtn').click(function() {
            $('html, body').animate({
                scrollTop: 0
            }, 600);
        });
        //btn Menu
        $('.btn-menu').click(function() {
            body.append(popup);
            $('.left-menu').css({
                "left": "0"
            });
        });
        //popup
        body.on('click', '.popup', function() {
            $('.left-menu').css({
                "left": "-252px"
            });
            $('.popup').remove();
        });
        //get data
        get_data();

        function get_data() {
            // alert(lang);
            $.ajax({
                url: '<?php echo $BASE_URL; ?>home/action/get_data.php',
                type: 'POST',
                data: {
                    'lang': lang,
                },
                cache: false,
                dataType: "json",
                beforeSend: function() {
                    // body.append(loading);
                },
                success: function(data) {

                    txt = '';
                    for (i = 0; i < data.length; i++) {
                        var itemBox = `
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 item-box">
                            <div class="box">
                                <img src="<?php echo $BASE_URL; ?>admin/img/${data[i]['img']}" alt="">
                                <h1>${data[i]['name']}</h1>
                                <ul>
                                    <li>DETAILS</li>
                                    <li>${data[i]['detail']}</li>
                                </ul>
                            </div>
                        </div>
                        `;
                        txt += itemBox;
                    }
                    dataBox.html(txt);
                }
            });
        }
    });
</script>

</html>