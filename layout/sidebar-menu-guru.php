 <div class="sidebar-menu">
     <ul class="menu">
         <li class="sidebar-title">Menu</li>

         <li class="sidebar-item <?php if ($pages == "dashboard") { ?> active <?php } else { ?> <?php } ?>">
             <a href="?pages=dashboard" class='sidebar-link'>
                 <i class="bi bi-grid-fill"></i>
                 <span>Dashboard</span>
             </a>
         </li>
         <li class="sidebar-item  has-sub <?php if ($pages == "jadwal-pelajaran-guru") { ?> active <?php } else if ($pages == "penilaian-guru") { ?> active <?php } else { ?> <?php } ?>">
             <a href="#" class='sidebar-link'>
                 <i class="bi bi-tag-fill"></i>
                 <span>Data Akademik</span>
             </a>
             <ul class="submenu <?php if ($pages == "jadwal-pelajaran-guru") { ?> active <?php } else if ($pages == "penilaian-guru") { ?> active <?php } ?>">
                 <!-- <li class="submenu-item">
                     <a href="?pages=jadwal-pelajaran"><i class="bi bi-chevron-double-right"></i> Jadwal Pelajaran</a>
                 </li> -->
                 <li class="submenu-item <?php if ($pages == "jadwal-pelajaran-guru") { ?> active <?php } else { ?> <?php } ?>">
                     <a href="?pages=jadwal-pelajaran-guru"><i class="bi bi-chevron-double-right"></i> Jadwal Pelajaran</a>
                 </li>
                 <li class="submenu-item <?php if ($pages == "penilaian-guru") { ?> active <?php } else { ?> <?php } ?>">
                     <a href="?pages=penilaian-guru"><i class="bi bi-chevron-double-right"></i> Penilaian</a>
                 </li>
             </ul>
         </li>


         <li class="sidebar-item <?php if ($pages == "dokumen-guru") { ?> active <?php } else { ?> <?php } ?>">
             <a href="?pages=dokumen-guru" class='sidebar-link'>
                 <i class="bi bi-file-earmark-medical"></i>
                 <span>Dokumen</span>
             </a>
         </li>


         <li class="sidebar-item">
             <a href="?pages=logout" class='sidebar-link'>
                 <i class="bi bi-power"></i>
                 <span>Logout</span>
             </a>
         </li>
         <!-- <li class="sidebar-item">
 			<a href="?pages=update" class='sidebar-link'>
 				<i class="bi bi-arrow-up-circle-fill"></i>
 				<span>Update</span>
 			</a>
 		</li> -->
     </ul>
 </div>