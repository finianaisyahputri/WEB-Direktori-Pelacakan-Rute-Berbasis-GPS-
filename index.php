<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <title>mywebsite</title>
        <link href="style/style.css" type="text/css" rel="stylesheet"/>
    </head>

    <body>
        <div id="container">
            <div id="header">
                <h1>PERTEMUAN I -- SISTEM PAKAR</h1>
            </div>

            <div id="sidebar">
                <h3>navigasi</h3>
                <ul id="navmenu">
                    <li><a href="?module=profil#pos" class="selected">profil</a></li>
                    <li><a href="?module=rumah#pos">data rumah</a></li>
                    <li><a href="?module=galeri#pos">galeri</a></li>
                    <li><a href="?module=jadwal#pos">jadwal kuliah</a></li>
                    <li><a href="?module=dafreg#pos">register</a></li>
                    <li><a href="?module=lihat#pos">lihat</a></li>
                    <li><a href="?module=cari#pos">cari</a></li>
                </ul>
               <!-- KODE LOGIN -->
<div id="login" style="margin-top: 20px; padding: 10px; border-top: 1px dashed #0000ff;">
            <?php 
            if(!isset($_SESSION)) session_start(); 
            if(!isset($_SESSION['username'])) { 
            ?>
                <form action="?module=loginproc#pos" method="post" style="margin: 0;">
                    <span style="font-size: 12px; font-weight: bold;">Username</span><br />
                    <input type="text" name="username" style="width: 120px; margin-bottom: 5px;" /><br />
                    
                    <span style="font-size: 12px; font-weight: bold;">Password</span><br />
                    <input type="password" name="password" style="width: 120px; margin-bottom: 10px;" /><br />
                    
                    <input type="submit" value="Login" style="cursor: pointer;" />
                </form>
            <?php } else { ?>
                <div style="font-size: 12px;">
                    <b><?php echo $_SESSION['username']; ?><br> <br>
                    <a href="?module=logout" style="color: blue;">Keluar</a>
                </div>
            <?php } ?>
            </div>
            <!-- AKHIR KODE LOGIN -->
            </div>

            <div id="page"> 
                <h2></h2>
                <?php if(isset($_GET['module']))
                    include "konten/$_GET[module].php";
                else
                    include "konten/home.php";?>
            </div>

            <div id="clear"></div>
            <div id="footer">
                <p>&copy; 2010</p>
            </div>
            </div>
    </body>
</html>