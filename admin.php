<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Modern Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
</head>
<body>
   <input type="checkbox" id="menu-toggle">
    <div class="sidebar">
        <div class="side-header">
            <h3>M<span>odern</span></h3>
        </div>
        
        <div class="side-content">
            <div class="profile">
                <div class="profile-img bg-img" style="background-image: url(./logonew.jpg)"></div>
                <h4>NVCA</h4>
                <small>Admin Of This Page</small>
            </div>

            <div class="side-menu">
                <ul>
                    <li>
                       <a href="./admin.php" class="active">
                            <span class="las la-home"></span>
                            <small>Dashboard</small>
                        </a>
                    </li>
                    <li>
                       <a href="./adminc.html">
                            <span class="las la-user-alt"></span>
                            <small>Customer</small>
                        </a>
                    </li>
                    <li>
                        <a href="./adminh.php">
                             <span class="las la-shopping-cart"></span>
                             <small>Orders</small>
                         </a>
                     </li>
                     <li>
                        <a href="./adminp.html">
                             <span class="las la-clipboard-list"></span>
                             <small>Products</small>
                         </a>
                     </li>
                     <li>
                        <a href="./admindnew.html">
                             <span class="las la-tasks"></span>
                             <small>Total</small>
                         </a>
                     </li>
                    <li>
                       <a href="">
                            <span class="las la-envelope"></span>
                            <small>Mailbox</small>
                        </a>
                    </li>
                    
                    
                    

                </ul>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        
        <header>
            <div class="header-content">
                <label for="menu-toggle">
                    <span class="las la-bars"></span>
                </label>
                
                <div class="header-menu">
                    <label for="">
                        <span class="las la-search"></span>
                    </label>
                    
                    <div class="notify-icon">
                        <span class="las la-envelope"></span>
                        <span class="notify">4</span>
                    </div>
                    
                    <div class="notify-icon">
                        <span class="las la-bell"></span>
                        <span class="notify">3</span>
                    </div>
                    
                    <div class="user">
                        <div class="bg-img" style="background-image: url(./ka.jpg)"></div>
                        
                        <span class="las la-power-off"></span>
                        <span>Logout</span>
                    </div>
                </div>
            </div>
        </header>
        
        
        <main>
            
            <div class="page-header">
                <h1>Dashboard</h1>
                <small>Home / Dashboard</small>
            </div>
            
            <div class="page-content">
            
                <div class="analytics">

                    <div class="card">
                        <div class="card-head">
                            <h2>107,200</h2>
                            <span class="las la-user-friends"></span>
                        </div>
                        <div class="card-progress">
                            <small>User activity this month</small>
                            <div class="card-indicator">
                                <div class="indicator one" style="width: 60%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <h2>340,230</h2>
                            <span class="las la-eye"></span>
                        </div>
                        <div class="card-progress">
                            <small>Page views</small>
                            <div class="card-indicator">
                                <div class="indicator two" style="width: 80%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <h2>$653,200</h2>
                            <span class="las la-shopping-cart"></span>
                        </div>
                        <div class="card-progress">
                            <small>Monthly revenue growth</small>
                            <div class="card-indicator">
                                <div class="indicator three" style="width: 65%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-head">
                            <h2>47,500</h2>
                            <span class="las la-envelope"></span>
                        </div>
                        <div class="card-progress">
                            <small>New E-mails received</small>
                            <div class="card-indicator">
                                <div class="indicator four" style="width: 90%"></div>
                            </div>
                        </div>
                    </div>

                </div>


                <div class="records table-responsive">

                    <div class="record-header">
                        <div class="add">
                            <span>Entries</span>
                            <select name="" id="">
                                <option value="">ID</option>
                            </select>
                            <button>Add new Admin</button>
                        </div>

                        <div class="browse">
                           <input type="search" placeholder="Search" class="record-search">
                            <select name="" id="">
                                <option value="">Status</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <table width="100%">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><span class="las la-sort"></span> ADMIN</th>
                                    <th><span class="las la-sort"></span> JOINING DATE</th>
                                    <!-- <th><span class="las la-sort"></span> PRODUCT MANAGEMENT</th>
                                    <th><span class="las la-sort"></span> CLIENT MANAGEMENT</th> -->
                                    <th><span class="las la-sort"></span> IMFORMATION</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#1009</td>
                                    <td>
                                        <div class="client">
                                           <div class="client-img bg-img" style="background-image: url(./ka.jpg)"></div>
                                            <div class="client-info">
                                                <h4>Võ Kiều Anh</h4>
                                                <small>kieuanh@gmail.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        10 October, 2023
                                    </td>
                                    <!-- <td>
                                       <div class="actions-pm actions">
                                        <a href="./adminp.html" class=""><span class="las la-eye"></span></a>
                                        </div>
                                    
                                    <td>
                                        <div class="actions-pm actions">
                                            <a href="./adminc.html" class=""><span class="las la-eye"></span></a>
                                        </div>
                                    </td> -->
                                    <td>
                                        <div class="actions">
                                            <span class="lab la-telegram-plane"></span>
                                            <a href="./tttkAd.html" class=""><span class="las la-eye"></span></a>
                                            <span class="las la-ellipsis-v"></span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#1021</td>
                                    <td>
                                        <div class="client">
                                           <div class="client-img bg-img" style="background-image: url(./mc.jpg)"></div>
                                            <div class="client-info">
                                                <h4>Phạm Nguyễn Minh Châu</h4>
                                                <small>minhchau@gmail.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        10 October, 2023
                                    </td>
                                    <!-- <td>
                                        <div class="actions-pm actions">
                                            <a href="./adminp.html" class=""><span class="las la-eye"></span></a>
                                            </div>
                                    <td>
                                        <div class="actions-pm actions">
                                            <a href="./adminc.html" class=""><span class="las la-eye"></span></a>
                                        </div>
                                    </td> -->
                                    <td>
                                        <div class="actions">
                                            <span class="lab la-telegram-plane"></span>
                                            <a href="./tttkAd.html" class=""><span class="las la-eye"></span></a>
                                            <span class="las la-ellipsis-v"></span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#1142</td>
                                    <td>
                                        <div class="client">
                                           <div class="client-img bg-img" style="background-image: url(./tn.jpg)"></div>
                                            <div class="client-info">
                                                <h4>Đặng Nguyễn Tâm Như</h4>
                                                <small>tamnhu@gmail.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        10 October, 2023
                                    </td>
                                    <!-- <td>
                                        <div class="actions-pm actions">
                                            <a href="./adminp.html" class=""><span class="las la-eye"></span></a>
                                            </div>
                                    <td>
                                        <div class="actions-pm actions">
                                            <a href="./adminc.html" class=""><span class="las la-eye"></span></a>
                                        </div>
                                    </td> -->
                                    <td>
                                        <div class="actions">
                                            <span class="lab la-telegram-plane"></span>
                                            <a href="./tttkAd.html" class=""><span class="las la-eye"></span></a>
                                            <span class="las la-ellipsis-v"></span>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#1257</td>
                                    <td>
                                        <div class="client">
                                           <div class="client-img bg-img" style="background-image: url(./kv.jpg)"></div>
                                            <div class="client-info">
                                                <h4>Trần Đỗ Khánh Vy</h4>
                                                <small>khanhvy@gmail.com</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        10 October, 2023
                                    </td>
                                    <!-- <td>
                                        <div class="actions-pm actions">
                                            <a href="./adminp.html" class=""><span class="las la-eye"></span></a>
                                            </div>
                                    <td>
                                        <div class="actions-pm actions">
                                            <a href="./adminc.html" class=""><span class="las la-eye"></span></a>
                                        </div>
                                    </td> -->
                                    <td>
                                        <div class="actions">
                                            <span class="lab la-telegram-plane"></span>
                                            <a href="./tttkAd.html" class=""><span class="las la-eye"></span></a>
                                            <span class="las la-ellipsis-v"></span>
                                        </div>
                                    </td>
                                </tr>
                                
                                
                            </tbody>
                        </table>
                    </div>

                </div>
            
            </div>
            
        </main>
        
    </div>
</body>
</html>