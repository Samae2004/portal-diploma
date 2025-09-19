
       
      <link rel="icon" href="images/fevicon.png" type="/template-admin/image/png" />
      <!-- bootstrap css -->
      <link rel="stylesheet" href="/template-admin/css/bootstrap.min.css" />
      <!-- site css -->
      <link rel="stylesheet" href="/template-admin/style.css" />
      <!-- responsive css -->
      <link rel="stylesheet" href="/template-admin/css/responsive.css" />
      
      <!-- select bootstrap -->
      <link rel="stylesheet" href="/template-admin/css/bootstrap-select.css" />
      <!-- scrollbar css -->
      <link rel="stylesheet" href="/template-admin/css/perfect-scrollbar.css" />
      <!-- custom css -->
      <link rel="stylesheet" href="/template-admin/css/custom.css" />
      
      <style>
                  .upload-area {
              border: 2px dashed #ccc;
              border-radius: 8px;
              padding: 40px;
              text-align: center;
              cursor: pointer;
              transition: all 0.3s ease;
          }

          .upload-area:hover,
          .upload-area.dragover {
              border-color: #007bff;
              background-color: #f8f9ff;
          }

          .preview-table {
              max-height: 400px;
              overflow-y: auto;
          }

        
      </style>
      {{-- sidebar --}}
      <style>
      /* Active Menu Item Styles */

/* Main menu items when active */
.sidebar_blog_2 ul.components > li.active > a {
    background-color: #9bd7c5 !important; /* Blue background for active item */
    color: #193e35 !important; /* White text */
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,123,255,0.3);
}

/* Main menu items hover effect */
.sidebar_blog_2 ul.components > li > a:hover {
    background-color: #e9ecef !important;
    color: #333 !important;
    transition: all 0.3s ease;
    border-radius: 4px;
}

/* Submenu items when active */
.sidebar_blog_2 ul.components > li > ul > li.active > a {
    background-color: #28a745 !important; /* Green background for active submenu item */
    color: #ffffff !important;
    border-radius: 4px;
    margin-left: 10px;
    padding-left: 15px;
    border-left: 3px solid #2e6a58; /* Yellow accent border */
    font-weight: bold;
}

/* Specific styling for collapsed submenu items */
.sidebar_blog_2 ul.collapse > li.active > a {
    background-color: #28a745 !important; /* Green for active submenu */
    color: #9bd7c5 !important;
    border-radius: 4px;
    font-weight: bold;
    border-left: 3px solid #2e6a58;
}

/* Submenu items hover effect */
.sidebar_blog_2 ul.components > li > ul > li > a:hover {
    background-color: #8fcbb9 !important;
    color: #0e4a38ff !important;
    border-radius: 4px;
    margin-left: 10px;
    padding-left: 15px;
    transition: all 0.3s ease;
}

/* Active parent menu when submenu is active */
.sidebar_blog_2 ul.components > li:has(ul li.active) > a {
    background-color: rgba(0,123,255,0.1) !important;
    color: #9bd7c5 !important;
    border-radius: 4px;
}

/* Icon color changes for active items */
.sidebar_blog_2 ul.components > li.active > a > i {
    color: #2e6a58 !important; /* Yellow color for active icons */
}

.sidebar_blog_2 ul.components > li > ul > li.active > a > i {
    color: #2e6a58 !important; /* Yellow color for active submenu icons */
}

/* Smooth transitions for all menu items */
.sidebar_blog_2 ul.components li a {
    transition: all 0.3s ease;
    padding: 10px 15px;
    display: block;
    text-decoration: none;
}

/* Ensure collapsed menus show when parent is active */
.sidebar_blog_2 ul.components > li > ul.collapse.show {
    background-color: rgba(0,0,0,0.05);
    border-radius: 4px;
    padding: 5px 0;
}

/* Alternative color scheme (uncomment to use) */
/*
.sidebar_blog_2 ul.components > li.active > a {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: #ffffff !important;
    border-radius: 6px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.sidebar_blog_2 ul.components > li > ul > li.active > a {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
    color: #ffffff !important;
    border-radius: 4px;
    margin-left: 10px;
    border-left: 3px solid #ffffff;
}
*/
      </style>