            <!--Beginning of nav-->
            <nav id="menu">
            <div id='cssmenu'>
                <ul>
                <?php
                $menu=array();  
        

                 $menu['Home']=array('href'=>'/','icon_class'=>'fa fa-home');

                $menu['My Account']=array('href'=>'#','class'=>'has-sub','icon_class'=>'fa fa-user','id'=>'my_account');
                $menu['My Account']['submenu']["Logged in as {$_SESSION['user_data']['first_name']}"]=array('href'=>'#');
                $menu['My Account']['submenu']['Change Theme']=array('href'=>'/users/change_theme','class'=>'open_modal');
                $menu['My Account']['submenu']['Change Password']=array('href'=>'/users/change_password','class'=>'open_modal');
                $menu['My Account']['submenu']['Logout']=array('href'=>'/logout');
                echo generate_menu($menu);
                ?>
            </ul>
            </div>
            </nav>
             <!--End of nav-->
