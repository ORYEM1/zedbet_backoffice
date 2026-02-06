<!DOCTYPE html>
<html>
    <head>
        <title><?php echo $title??'Zedbet' ?></title>
        <link rel="icon" href="/resources/images/icon.png">

        <!-- jQuery -->
        <script src="/resources/lib/jquery-3.7.1.min.js"></script>

        <!--Font Awesome-->
        <link rel="stylesheet" href="/resources/lib/font-awesome/css/font-awesome.min.css">

        <!--DataTables-->
        <link rel="stylesheet" href="/resources/lib/DataTables/datatables.min.css">
        <script src="/resources/lib/DataTables/datatables.min.js"></script>

        <!--jQuery Modal-->
        <link rel="stylesheet" href="/resources/lib/jQueryModal/jQuery.modal.min.css">
        <script src="/resources/lib/jQueryModal/jQuery.modal.min.js"></script>

        <!-- Custom Javascript -->
        <script src="/resources/js/main.js"></script>

        <!--Custom style sheets-->
        <link rel="stylesheet" href="/resources/css/menu.css">
        <link rel="stylesheet" href="/resources/css/style.css">
        <link rel="stylesheet" href="/resources/css/dashboard.css">
        <link rel="stylesheet" href="/resources/css/base.css">
        <link rel="stylesheet" href="/resources/css/loader.css">
        <link rel="stylesheet" href="/resources/css/header.css">
        <link rel="stylesheet" href="/resources/css/footer.css">
        <link rel="stylesheet" href="/resources/css/data_tables.css">
        <link rel="stylesheet" href="/resources/css/buttons.css">
        <link rel="stylesheet" href="/resources/css/jquery_modal.css">
        <link rel="stylesheet" href="/resources/css/form.css">
       

        <?php
        if(isset($data_tables_config))
        {
            ?>
            <script type="text/javascript">
                $(document).ready(function() {
                    $('#data').DataTable(<?php echo $data_tables_config??'' ?>);
                } );
            </script>
            <?php
        }
        ?>
    </head>
    <body>
    <header id="page_header">
        
            <?php echo view('menu') ?>            
        
    </header>
    <!--Beginning of #separator-->
    <section id="separator">
    </section>
    <!--End of #separator-->

    <div id="container">
				<!-- #left_column -->
				<div id="left_column">
					<div id="left_panel">
						<?php echo view('dashboard') ?>
					</div>
					<!-- #middle_panel -->
					<!-- Beginning of #content -->
             <section id="content">
                 <?php echo isset($content_view)?view($content_view):'' ?>
             </section>
    <!-- End of #content -->
					<!-- End #middle_panel -->
				</div>
				<!-- End #left_column -->

				
				<!-- <div class="clear"></div> -->
				<div class="clear" style="height: 10px;"></div>
			</div>
    <!-- End of #content -->



    <!-- Beginning of #footer -->
    <footer id="page_footer">
        <p> Copyright &copy; zedbet uganda Limited</p>
    </footer>
    <!-- End of #footer -->

    <!-- Beginning of #processing -->
    <div id="processing">
        <div id="loader_container">
            <div class="loader"></div>
        </div>
    </div>
    <!-- End of #processing -->

    <!-- Beginning of #uploading -->
    <div id="uploading">
        <div id="uploading_loader_container">
            <div class="uploading_loader"></div>
        </div>
    </div>
    <!-- End of #uploading -->

    <!-- Beginning of #Advanced Search -->
    <div id="advanced_search" class="modal">
        <?php
            if(isset($advanced_search_fields))
            {
                echo view('advanced_search');
            }
        ?>
    </div>
    <!-- End of #Advanced Search -->

    <!-- Beginning of #jQuery Modal -->
    <div id="jquery_modal" class="modal">
    <header></header>
    <main></main>
    <footer></footer>
    </div>
    <!-- End of #jQuery Modal -->

    </body>

</html>