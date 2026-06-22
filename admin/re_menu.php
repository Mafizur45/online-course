<div class="container">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#"><?php echo $organization_sort_name ; ?></a>
            </div>
            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                    <li class=<?php if(basename($_SERVER['PHP_SELF']) == 'home.php') {echo'active';} else {echo'';} ?>>
                        <a href="home.php">Home</a>
							<li>
                                <a href="#">About</a>
                            </li>	
							<li>
                                <a href="#">Academic</a>
							<li>
                                <a href="#">Admission</a>
                            </li>
							<li>
                                <a href="#">Research</a>
                            </li>	
							<li>
                                <a href="#">Campus</a>
							<li>
                                <a href="#">News & Update</a>
                            </li>
							<li>
                                <a href="#">Conference</a>
							<li>
                                <a href="#">Online Admission</a>
                            </li>
							<li>
                                <a href="logout.php">Logout</a>
                            </li>
                            </li>
                    
                </ul>
            </div>
           
        </div>
		