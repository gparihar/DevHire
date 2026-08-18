<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevHire</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root{
            --sidebar-width:260px;
            --brand-blue:#0d6efd;
            --brand-blue-dark:#084298;
            --page-bg:#f5f7fb;
        }

        body{
            background:var(--page-bg);
            color:#172033;
        }

        .app-shell{
            min-height:100vh;
        }

        .sidebar{
            width:var(--sidebar-width);
            background:linear-gradient(180deg,var(--brand-blue-dark),var(--brand-blue));
            border-radius:0 24px 24px 0;
            box-shadow:0 18px 45px rgba(13,110,253,.25);
            color:#fff;
            overflow:hidden;
        }

        .desktop-sidebar{
            position:fixed;
            inset:16px auto 16px 0;
            min-height:calc(100vh - 32px);
            z-index:1030;
        }

        .brand-mark{
            width:42px;
            height:42px;
            border-radius:14px;
            background:rgba(255,255,255,.18);
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:700;
        }

        .sidebar .nav-label{
            color:rgba(255,255,255,.65);
            font-size:.72rem;
            letter-spacing:.08em;
            padding:0 18px 8px;
            text-transform:uppercase;
        }

        .sidebar-nav{
            padding:0 12px;
        }

        .sidebar-link{
            align-items:center;
            border-radius:14px;
            color:rgba(255,255,255,.86);
            display:flex;
            gap:12px;
            margin-bottom:6px;
            padding:12px 14px;
            text-decoration:none;
            transition:background-color .2s ease,color .2s ease,transform .2s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active{
            background:rgba(255,255,255,.16);
            color:#fff;
            transform:translateX(3px);
        }

        .sidebar-link.active{
            box-shadow:inset 3px 0 0 #fff;
        }

        .sidebar-link i{
            color:#fff;
            font-size:1.08rem;
            width:20px;
        }

        .role-badge{
            background:rgba(255,255,255,.16);
            border:1px solid rgba(255,255,255,.25);
            color:#fff;
        }

        .content{
            flex:1;
            min-height:100vh;
            padding:88px 24px 24px;
        }

        @media (min-width:992px){
            .content{
                margin-left:var(--sidebar-width);
                padding:96px 32px 28px;
            }
        }

        .top-navbar{
            backdrop-filter:blur(12px);
            background:rgba(255,255,255,.9);
            border:1px solid rgba(15,23,42,.06);
            border-radius:0 0 18px 18px;
            box-shadow:0 12px 30px rgba(15,23,42,.08);
            left:0;
            right:0;
            top:0;
            z-index:1020;
        }

        @media (min-width:992px){
            .top-navbar{
                left:var(--sidebar-width);
            }
        }

        .top-role-badge{
            background:#e7f1ff;
            color:var(--brand-blue);
        }

        .nav-icon-btn{
            align-items:center;
            border-radius:14px;
            display:inline-flex;
            height:40px;
            justify-content:center;
            width:40px;
        }

        .brand-logo{
            width:64px;
            height:64px;
            object-fit:cover;
            border-radius:8px;
        }

        .app-footer{
            border-top:1px solid rgba(15,23,42,.08);
            color:#6c757d;
            font-size:.9rem;
            margin-top:32px;
            padding-top:18px;
        }

        .ui-empty-state{
            padding:3rem 1rem;
            text-align:center;
        }

        .ui-empty-icon{
            align-items:center;
            background:#e7f1ff;
            border-radius:18px;
            color:var(--brand-blue);
            display:inline-flex;
            height:56px;
            justify-content:center;
            width:56px;
        }

        .btn,
        .card,
        .table-card{
            transition:background-color .2s ease,border-color .2s ease,box-shadow .2s ease,color .2s ease,transform .2s ease;
        }

        .btn.is-loading{
            pointer-events:none;
        }

        .status-badge{
            border-radius:50rem;
            font-weight:600;
            padding:.42rem .65rem;
        }
    </style>
</head>
<body>
