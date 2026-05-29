<!-- SIDEBAR START -->
<aside class="sidebar" id="sidebar">

    <!-- Logo -->
    <div class="sidebar-logo">

        <div class="logo-icon">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>

        <div class="logo-text">
            <h2>St. Hilda's</h2>
            <span>Finance ERP</span>
        </div>

    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">

        <!-- Dashboard -->
        <a href="{{ route('home') }}" class="nav-item">

            <span class="nav-icon">
                <i class="fa-solid fa-grip"></i>
            </span>

            <span class="nav-label">
                Dashboard
            </span>

        </a>


        <!-- INCOME -->
        <div class="nav-item dropdown-btn" onclick="toggleMenu('incomeMenu')">

            <div class="left">

                <span class="nav-icon">
                    <i class="fa-solid fa-money-bill-trend-up"></i>
                </span>

                <span class="nav-label">
                    Income
                </span>

            </div>

            <span class="dropdown-icon">
                <i class="fa-solid fa-chevron-down"></i>
            </span>

        </div>

        <div class="submenu" id="incomeMenu">

            <a href="{{ route('income.create') }}" class="nav-item sub-item">

                <i class="fa-solid fa-plus nav-icon"></i>

                <span>
                    Add Income
                </span>

            </a>

            <a href="/income" class="nav-item sub-item">

                <i class="fa-solid fa-list nav-icon"></i>

                <span>
                    Income Listing
                </span>

            </a>

        </div>


        <!-- EXPENSE -->
        <div class="nav-item dropdown-btn" onclick="toggleMenu('expenseMenu')">

            <div class="left">

                <span class="nav-icon">
                    <i class="fa-solid fa-receipt"></i>
                </span>

                <span class="nav-label">
                    Expenses
                </span>

            </div>

            <span class="dropdown-icon">
                <i class="fa-solid fa-chevron-down"></i>
            </span>

        </div>

        <div class="submenu" id="expenseMenu">

            <a href="{{ route('expense.create') }}" class="nav-item sub-item">

                <i class="fa-solid fa-plus nav-icon"></i>

                <span>
                    Add Expense
                </span>

            </a>

            <a href="/expense" class="nav-item sub-item">

                <i class="fa-solid fa-list nav-icon"></i>

                <span>
                    Expense Listing
                </span>

            </a>

        </div>


        <!-- PAYROLL -->
        <div class="nav-item dropdown-btn" onclick="toggleMenu('payrollMenu')">

            <div class="left">

                <span class="nav-icon">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </span>

                <span class="nav-label">
                    Payroll
                </span>

            </div>

            <span class="dropdown-icon">
                <i class="fa-solid fa-chevron-down"></i>
            </span>

        </div>

        <div class="submenu" id="payrollMenu">

            <a href="{{ route('payroll.create') }}" class="nav-item sub-item">

                <i class="fa-solid fa-plus nav-icon"></i>

                <span>
                    Add Payroll
                </span>

            </a>

            <a href="/payroll" class="nav-item sub-item">

                <i class="fa-solid fa-list nav-icon"></i>

                <span>
                    Payroll Listing
                </span>

            </a>

        </div>


        <!-- LOGOUT -->
        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit" class="nav-item logout-btn">

                <span class="nav-icon">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </span>

                <span class="nav-label">
                    Logout
                </span>

            </button>

        </form>

    </nav>

</aside>
<!-- SIDEBAR END -->


<style>

/* ===== SIDEBAR ===== */

.sidebar{
    width:260px;
    height:100vh;
    background:#111827;
    color:#fff;
    position:fixed;
    top:0;
    left:0;
    padding:20px 15px;
    overflow-y:auto;
}

/* ===== LOGO ===== */

.sidebar-logo{
    display:flex;
    align-items:center;
    gap:12px;
    margin-bottom:30px;
    padding-bottom:20px;
    border-bottom:1px solid #374151;
}

.logo-icon{
    width:42px;
    height:42px;
    border-radius:10px;
    background:#2563eb;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
}

.logo-text h2{
    font-size:18px;
    margin:0;
    color:#fff;
}

.logo-text span{
    font-size:12px;
    color:#cbd5e1;
}

/* ===== NAVIGATION ===== */

.sidebar-nav{
    display:flex;
    flex-direction:column;
    gap:6px;
}

.nav-item{
    width:100%;
    display:flex;
    align-items:center;
    gap:12px;
    padding:12px 14px;
    border-radius:10px;
    text-decoration:none;
    color:#fff;
    transition:0.3s;
    font-size:15px;
    border:none;
    background:none;
    cursor:pointer;
    text-align:left;
}

.nav-item:hover{
    background:#1f2937;
}

.nav-item.active{
    background:#2563eb;
}

/* ===== ICON ===== */

.nav-icon{
    width:20px;
    text-align:center;
    font-size:15px;
}

/* ===== TEXT ===== */

.nav-label{
    color:#fff;
    font-weight:500;
}

/* ===== DROPDOWN ===== */

.dropdown-btn{
    justify-content:space-between;
    cursor:pointer;
}

.dropdown-btn .left{
    display:flex;
    align-items:center;
    gap:12px;
}

.dropdown-icon{
    font-size:12px;
}

/* ===== SUBMENU ===== */

.submenu{
    display:none;
    flex-direction:column;
    margin-left:15px;
    margin-top:5px;
    margin-bottom:8px;
    border-left:1px solid #374151;
    padding-left:10px;
}

.submenu.show{
    display:flex;
}

.sub-item{
    padding:10px 12px;
    font-size:14px;
    background:transparent;
}

.sub-item:hover{
    background:#1e293b;
}

/* ===== LOGOUT ===== */

.logout-btn{
    margin-top:10px;
}

/* ===== MAIN CONTENT ===== */

.main{
    margin-left:260px;
    width:calc(100% - 260px);
    min-height:100vh;
    background:#f3f4f6;
}

/* ===== RESPONSIVE ===== */

@media(max-width:768px){

    .sidebar{
        transform:translateX(-100%);
        transition:0.3s;
    }

    .sidebar.show{
        transform:translateX(0);
    }

    .main{
        margin-left:0;
        width:100%;
    }

}

</style>


<script>

function toggleMenu(menuId)
{
    const menu = document.getElementById(menuId);

    // Close all menus
    document.querySelectorAll('.submenu').forEach(sub => {

        if(sub.id !== menuId){
            sub.classList.remove('show');
        }

    });

    // Toggle current menu
    menu.classList.toggle('show');
}

</script>