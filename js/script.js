/*=========================================
        GOVERNMENT HOSPITAL
        script.js
=========================================*/

// ==========================
// Active Navigation
// ==========================

const navLinks = document.querySelectorAll("nav ul li a");

navLinks.forEach(link => {

    link.addEventListener("click", function(){

        navLinks.forEach(item => item.classList.remove("active"));

        this.classList.add("active");

    });

});

// ==========================
// Smooth Scroll
// ==========================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {

    anchor.addEventListener("click", function(e){

        const href = this.getAttribute("href");
        if (!href || href === "#") {
            return;
        }

        const target = document.querySelector(href);

        if(target){

            e.preventDefault();

            target.scrollIntoView({

                behavior:"smooth"

            });

        }

    });

});

// ==========================
// Hero Fade Animation
// ==========================

window.addEventListener("load",()=>{

    const hero=document.querySelector(".hero");

    if(hero){

        hero.style.opacity="0";

        hero.style.transition="0.8s";

        setTimeout(()=>{

            hero.style.opacity="1";

        },100);

    }

});

// ==========================
// Card Animation
// ==========================

const cards=document.querySelectorAll(".service-card,.doctor-card,.department-card");

cards.forEach((card,index)=>{

    card.style.opacity="0";

    card.style.transform="translateY(25px)";

    card.style.transition="0.5s";

    setTimeout(()=>{

        card.style.opacity="1";

        card.style.transform="translateY(0)";

    },80*index);

});

// ==========================
// Emergency Button Alert
// ==========================

const emergencyBtn=document.querySelector('.emergency .btn.red, a[href="tel:108"]');

if(emergencyBtn){

    emergencyBtn.addEventListener("click",()=>{

        alert("Emergency Number : 108");

    });

}

// ==========================
// Appointment Form Helpers (URL Prefill, Date Min, Dept-Doctor Sync)
// ==========================

const DEPT_DOCTOR_MAP = {
    "General Medicine": "Dr. Balakrishna",
    "Gynaecology": "Dr. Swarajalaxmi",
    "General Surgery": "Dr. Aiswaraya Rajalaxmi",
    "Dental": "Dr. Jhansi",
    "Pediatrics": "Dr. Rameshnaidu",
    "Anesthesia": "Dr. Sharath Chandra",
    "NCD Clinic": "Dr. Niharika Sri"
};

window.addEventListener("DOMContentLoaded",()=>{

    const params=new URLSearchParams(window.location.search);

    const deptParam=params.get("department");
    const docParam=params.get("doctor");

    const deptSelect=document.querySelector('select[name="department"]');
    const docSelect=document.querySelector('select[name="doctor"]');

    if(deptParam && deptSelect){

        Array.from(deptSelect.options).forEach(opt=>{

            if(opt.value.toLowerCase()===deptParam.toLowerCase() || opt.text.toLowerCase()===deptParam.toLowerCase()){
                deptSelect.value=opt.value;
            }

        });

    }

    if(docParam && docSelect){

        Array.from(docSelect.options).forEach(opt=>{

            if(opt.value.toLowerCase()===docParam.toLowerCase() || opt.text.toLowerCase()===docParam.toLowerCase()){
                docSelect.value=opt.value;
            }

        });

    }

    // Sync department <-> doctor on manual change
    if(deptSelect && docSelect){

        deptSelect.addEventListener("change",()=>{

            const mappedDoc=DEPT_DOCTOR_MAP[deptSelect.value];
            if(mappedDoc){
                docSelect.value=mappedDoc;
            }

        });

        docSelect.addEventListener("change",()=>{

            const matchedDept=Object.keys(DEPT_DOCTOR_MAP).find(
                d=>DEPT_DOCTOR_MAP[d]===docSelect.value
            );
            if(matchedDept){
                deptSelect.value=matchedDept;
            }

        });

    }

    // Prevent booking past dates
    const dateInput=document.querySelector('input[type="date"][name="date"]');
    if(dateInput){
        const now=new Date();
        const yyyy=now.getFullYear();
        const mm=String(now.getMonth()+1).padStart(2,"0");
        const dd=String(now.getDate()).padStart(2,"0");
        dateInput.min=`${yyyy}-${mm}-${dd}`;
    }

    // Live Doctor Filter (doctors.html)
    const docSearch=document.getElementById("doctor-search");
    const docPills=document.querySelectorAll(".filter-pill[data-dept]");
    const docEmpty=document.getElementById("doctor-empty");
    let activeDept="all";

    function filterDoctors(){
        const q=docSearch ? docSearch.value.trim().toLowerCase() : "";
        const items=document.querySelectorAll(".doctor-container .card-link");
        let shown=0;
        items.forEach(item=>{
            const text=item.textContent.toLowerCase();
            const dept=(item.dataset.dept || "").toLowerCase();
            const matchesSearch=q==="" || text.includes(q);
            const matchesDept=activeDept==="all" || dept===activeDept.toLowerCase();
            const visible=matchesSearch && matchesDept;
            item.style.display=visible ? "block" : "none";
            if(visible) shown++;
        });
        if(docEmpty) docEmpty.style.display=shown===0 ? "block" : "none";
    }

    if(docSearch){
        docSearch.addEventListener("input",filterDoctors);
    }

    docPills.forEach(pill=>{
        pill.addEventListener("click",()=>{
            docPills.forEach(p=>p.classList.remove("active"));
            pill.classList.add("active");
            activeDept=pill.dataset.dept || "all";
            filterDoctors();
        });
    });

    // Live Department Filter (departments.html)
    const deptSearch=document.getElementById("department-search");
    const deptEmpty=document.getElementById("department-empty");
    if(deptSearch){
        deptSearch.addEventListener("input",()=>{
            const q=deptSearch.value.trim().toLowerCase();
            const items=document.querySelectorAll(".department-container .card-link");
            let shown=0;
            items.forEach(item=>{
                const visible=q==="" || item.textContent.toLowerCase().includes(q);
                item.style.display=visible ? "block" : "none";
                if(visible) shown++;
            });
            if(deptEmpty) deptEmpty.style.display=shown===0 ? "block" : "none";
        });
    }

    // Live OP Timings Filter (timings.html)
    const timingSearch=document.getElementById("timing-search");
    const timingEmpty=document.getElementById("timing-empty");
    if(timingSearch){
        timingSearch.addEventListener("input",()=>{
            const q=timingSearch.value.trim().toLowerCase();
            const rows=document.querySelectorAll(".timing-table tbody tr");
            let shown=0;
            rows.forEach(row=>{
                const visible=q==="" || row.textContent.toLowerCase().includes(q);
                row.style.display=visible ? "" : "none";
                if(visible) shown++;
            });
            if(timingEmpty) timingEmpty.style.display=shown===0 ? "block" : "none";
        });
    }

    // Live Doctor Duty Badges (doctors.html)
    const doctorCards=document.querySelectorAll(".doctor-container .doctor-card");
    if(doctorCards.length>0 && typeof fetch==="function"){
        fetch("php/api_doctors.php")
            .then(r=>r.ok ? r.json() : null)
            .then(data=>{
                if(!data || !Array.isArray(data.doctors)) return;
                const statusMap={};
                data.doctors.forEach(d=>{
                    statusMap[(d.doctor_name || "").toLowerCase()]=d.status || "On Duty";
                });
                doctorCards.forEach(card=>{
                    const h3=card.querySelector("h3");
                    const badge=card.querySelector(".duty-badge");
                    if(!h3 || !badge) return;
                    const st=statusMap[h3.textContent.trim().toLowerCase()];
                    if(!st) return;
                    badge.textContent=st;
                    badge.classList.remove("duty-on","duty-leave");
                    badge.classList.add(st==="Leave" ? "duty-leave" : "duty-on");
                });
            })
            .catch(()=>{});
    }

    // FAQ Accordion
    document.querySelectorAll(".faq-question").forEach(btn=>{
        btn.addEventListener("click",()=>{
            const item=btn.closest(".faq-item");
            if(item) item.classList.toggle("open");
        });
    });

    // Back-to-Top Floating Button
    if(typeof document.createElement==="function" && document.body){
        const topBtn=document.createElement("button");
        topBtn.type="button";
        topBtn.className="back-to-top";
        topBtn.title="Back to Top";
        topBtn.setAttribute("aria-label","Back to Top");
        topBtn.innerHTML='<i class="fa-solid fa-arrow-up"></i>';
        document.body.appendChild(topBtn);

        topBtn.addEventListener("click",()=>{
            window.scrollTo({top:0,behavior:"smooth"});
        });

        window.addEventListener("scroll",()=>{
            if(window.scrollY>300){
                topBtn.classList.add("visible");
            }else{
                topBtn.classList.remove("visible");
            }
        });
    }

});

// ==========================
// Footer Year
// ==========================

const year=new Date().getFullYear();

const copy=document.querySelector(".copyright");

if(copy){

    copy.innerHTML="© "+year+" Government Hospital Information System. All Rights Reserved.";

}
