import './bootstrap';
import { createIcons, Building2, LayoutDashboard, DoorOpen, GraduationCap, CalendarCheck, Users, Bell, LogOut, Menu, Search, CalendarDays, ArrowUpRight, ClipboardList, Clock3, LoaderCircle, CircleCheck, CircleX, ArrowRight } from 'lucide';
import Chart from 'chart.js/auto';
createIcons({icons:{Building2,LayoutDashboard,DoorOpen,GraduationCap,CalendarCheck,Users,Bell,LogOut,Menu,Search,CalendarDays,ArrowUpRight,ClipboardList,Clock3,LoaderCircle,CircleCheck,CircleX,ArrowRight}});

const chart=document.getElementById('booking-status-chart');
if(chart){ const values=JSON.parse(chart.dataset.values); new Chart(chart,{type:'doughnut',data:{labels:['Menunggu','Diproses','Disetujui','Dibatalkan'],datasets:[{data:values,backgroundColor:['#f59e0b','#6366f1','#10b981','#f43f5e'],borderWidth:4,borderColor:'#fff',hoverOffset:5}]},options:{responsive:true,maintainAspectRatio:false,cutout:'73%',plugins:{legend:{display:false}}}}); }
/* FINAL SIDEBAR START */
const menuToggle = document.getElementById('sidebar-toggle');
const adminSidebar = document.getElementById('admin-sidebar');
if (menuToggle && adminSidebar) {
    const mobile = window.matchMedia('(max-width: 720px)');
    const backdrop = document.createElement('div');
    backdrop.className = 'admin-backdrop'; backdrop.hidden = true;
    document.body.append(backdrop);
    const sync = () => {
        const toggled = document.body.classList.contains('sidebar-toggled');
        menuToggle.setAttribute('aria-expanded', String(mobile.matches ? toggled : !toggled));
        backdrop.hidden = !(mobile.matches && toggled);
        adminSidebar.inert = mobile.matches && !toggled;
    };
    const close = () => { if (mobile.matches) { menuToggle.focus(); document.body.classList.remove('sidebar-toggled'); sync(); } };
    menuToggle.addEventListener('click', () => { document.body.classList.toggle('sidebar-toggled'); sync(); if (!backdrop.hidden) adminSidebar.querySelector('a')?.focus(); });
    backdrop.addEventListener('click', close);
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !backdrop.hidden) close(); });
    mobile.addEventListener('change', () => { document.body.classList.remove('sidebar-toggled'); sync(); });
    sync();
}
/* FINAL SIDEBAR END */