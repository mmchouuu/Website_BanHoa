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
                        <a href="./index.html">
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
                         <a href="./adminh.html" class="active">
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
            
            <!-- <div class="page-header">
                <h1>Dashboard</h1>
                <small>Home / Dashboard</small>
            </div> -->
            
            <div class="page-content">
            
                <div class="analytics">

                    <!-- <div class="card">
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
                    </div> -->

                    <!-- <div class="card">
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
                    </div> -->

                    <!-- <div class="card">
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
                    </div> -->

                    <!-- <div class="card">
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
                    </div> -->

                </div>


                <div class="records table-responsive">

                    <div class="record-header">
                        <div class="add">
                            <span>Time</span>
                             <div class="browse">
                                <input type="search" placeholder="1/10/2023-31/10/2023" class="record-search">
                             </div>
                             <div class="date-mot">
                                <span>From</span>
                                <input type="date" class="date">
                            </div>
                            <div class="date-hai">
                                <span>To</span>
                                <input type="date" class="date">
                            </div>
                            <!-- <div class="tk">
                                <button>Thống kê</button>
                            </div> -->
                        </div>


                        <div class="browse">
                           <input type="search" placeholder="Search" class="record-search">
                            <select name="" id="">
                                <option value="">ID</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <table width="100%">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th><span class="las la-sort"></span> CLIENT IMFORMATION</th>
                                    <th><span class="las la-sort"></span> PRODUCT</th>
                                    <th><span class="las la-sort"></span> TOTAL</th>
                                    <th><span class="las la-sort"></span> ORDER STATUS</th>
                                    <th><span class="las la-sort"></span> MORE</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#1</td>
                                    <td>
                                        <div class="client">
                                           <div class="client-img bg-img" style="background-image: url(./1.jpg)"></div>
                                            <div class="client-info">
                                                <h4>Andrew Bruno</h4>
                                                <div class=""><small>(+84) 234567777</small></div>
                                                <div class=""><small>bruno@crossover.org</small></div>
                                                <small>123 Hai Bà Trưng P.3 Q.1</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="">
                                            <span class="">
                                                Sugar Plum Fairy Cupcakes
                                            </span>
                                        </div>
                                        <small>Số lượng: 1</small>
                                    </td>
                                    <td>
                                        180.000đ
                                    </td>
                                    <td class="c-xuly">
                                        Chưa xử lý
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="history.html" class="imf"><span class="las la-eye"></span></a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#2</td>
                                    <td>
                                        <div class="client">
                                           <div class="client-img bg-img" style="background-image: url(./2.jpg)"></div>
                                            <div class="client-info">
                                                <h4>Sara Exty</h4>
                                                <div class=""><small>(+84) 234568888</small></div>
                                                <div class=""><small>sara@crossover.org</small></div>
                                                <small>3 Pastuer P.1 Q.3 </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="">
                                            <span class="">
                                                Pure Blueberry Cream Cake
                                            </span>
                                        </div>
                                        <small>Số lượng: 1</small>
                                    </td>
                                    <td>
                                        315.000đ 
                                    </td>
                                    <td>
                                        Đang xử lý
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="history.html" class="imf"><span class="las la-eye"></span></a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#3</td>
                                    <td>
                                        <div class="client">
                                           <div class="client-img bg-img" style="background-image: url(./3.jpg)"></div>
                                            <div class="client-info">
                                                <h4>Hana Bruno</h4>
                                                <div class=""><small>(+84) 234569999</small></div>
                                                <div class=""><small>hana@crossover.org</small></div>
                                                <small>23 Võ Thị Sáu P.3 Q.3</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="">
                                            <span class="">
                                                Eggnog Winter Wonderland Cupcakes
                                            </span>
                                        </div>
                                        <small>Số lượng: 2</small>
                                    </td>
                                    <td>
                                        360.000đ
                                    </td>
                                    <td class="ht">
                                        Hoàn thành
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="history.html" class="imf"><span class="las la-eye"></span></a>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#4</td>
                                    <td>
                                        <div class="client">
                                           <div class="client-img bg-img" style="background-image: url(./4.jpg)"></div>
                                            <div class="client-info">
                                                <h4>Exty Bruno</h4>
                                                <div class=""><small>(+84) 234560000</small></div>
                                                <div class=""><small>exty@crossover.org</small></div>
                                                <small>123 An Dương Vương P.5 Q.3</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="">
                                            <span class="">
                                                Multi-layer Chocolate Cake
                                            </span>
                                        </div>
                                        <small>Số lượng: 1</small>
                                    </td>
                                    <td>
                                        270.000đ
                                    </td>
                                    <td class="c-xuly">
                                        Chưa xử lý
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="history.html" class="imf"><span class="las la-eye"></span></a>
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