<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Modern Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="ka.css">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="./assets/fonts/fontawesome-free-6.4.2-web/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Merriweather+Sans:wght@300;400;500;600&display=swap');

        :root {
            --main-color: #22BAA0;
            --color-dark: #34425A;
            --text-grey: #B0B0B0;
        }

        * {
            margin: 0;
            padding: 0;
            text-decoration: none;
            list-style-type: none;
            box-sizing: border-box;
            font-family: 'Merriweather Sans', sans-serif;
        }

        table {
    width: 100%;
    border-collapse: collapse;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 8px;
    text-align: left;
}

th {
    background-color: #22BAA0;
    
}

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* Custom scrollbar for table */
        table::-webkit-scrollbar {
            width: 5px;
        }

        table::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        table::-webkit-scrollbar-thumb {
            background: var(--color-dark);
        }

        table::-webkit-scrollbar-thumb:hover {
            background: var(--main-color);
        }
    </style>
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
                        <a href="adhome.php">
                            <span class="las la-user-alt"></span>
                            <small>Users</small>
                        </a>
                    </li>
                    <li>
                        <a href="adorders.php"  class="active">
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
                            <small>Totals</small>
                        </a>
                    </li>
                    <li>

                        <a href="index.php">
                            <span class="las la-power-off"></span>
                            <small>Logout</small>
                        </a>
                        <?php
                                        echo"
                                        <a href='index.php?logout=true'><i class='fa fa-sign-out'></i> Logout</a>
                                        "
                                        ?>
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
                
            </div>
        </header>
        <main>
            <div class="page-content">
                <div class="analytics">
                </div>
                <div class="records table-responsive">
                    <!-- <div class="record-header">
                        <div class="add">
                            <a href="addusers.php" class=""><button>Adding New Users</button></a>
                        </div>
                    </div> -->
                    <div>
                        <table width="100%" class="table-container">
                        <h2 style="text-align: center;">LIST OF ORDERS</h2>
                        <table>
    <thead>
        <tr>
            <th style="text-align: center;">id</th>
            <th style="text-align: center;">users</th>
            <th style="text-align: center;">order date</th>
            <th style="text-align: center;">category of product</th>
            <th style="text-align: center;">phone</th>
            <th style="text-align: center;">address</th>
            <th style="text-align: center;">email</th>
            <th style="text-align: center;">payment method</th>
            <th style="text-align: center;">status</th>
        </tr>
    </thead>
    <tbody>
    </tbody>
</table>
                        </table>
                    </div>

                </div>

            </div>

        </main>

    </div>
</body>

</html>