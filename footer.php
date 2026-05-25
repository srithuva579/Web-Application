<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<footer style="background:#0b0f19; color:#fff; padding:40px 20px;">

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; max-width:1100px; margin:auto;">

        <!-- LEFT -->
        <div style="flex:1; min-width:250px; text-align:left;">
            
            <h4 style="margin-bottom:10px;">CONTACT US</h4>

            <p>📞 +94 77 285 4501</p>
            <p>✉️ supportTeam@globetrek.com</p>

            <div style="margin-top:10px;">
                <i class="fa fa-facebook" style="margin-right:10px; cursor:pointer;"></i>
                <i class="fa fa-instagram" style="margin-right:10px; cursor:pointer;"></i>
                <i class="fa fa-twitter" style="cursor:pointer;"></i>
            </div>
        </div>

        <!-- CENTER -->
        <div style="flex:1; min-width:250px; text-align:center;">
            <div style="
                width:70px;
                height:70px;
                border:2px solid #fff;
                border-radius:50%;
                display:flex;
                align-items:center;
                justify-content:center;
                margin:auto;
                font-size:22px;
                font-weight:bold;
            ">
                GT
            </div>

            <p style="margin-top:10px; font-size:14px; color:#94a3b8;">
                Explore Sri Lanka with GlobeTrek
            </p>
        </div>

        <!-- RIGHT -->
        <div style="flex:1; min-width:250px; text-align:right;">
            <h4 style="margin-bottom:10px;">Get Travel Updates</h4>
            <p style="font-size:13px; color:#94a3b8;">
                Discover new destinations and offers.
            </p>

            <div style="
                margin-top:10px;
                display:flex;
                justify-content:flex-end;
                align-items:center;
                border-bottom:1px solid #38bdf8;
                padding-bottom:5px;
                width:220px;
                margin-left:auto;
                gap:5px;
            ">
                <input type="email" id="subEmail" placeholder="Enter email"
                    style="
                        flex:1;
                        background:transparent;
                        border:none;
                        outline:none;
                        color:#fff;
                        font-size:14px;
                    ">

                <!-- FIXED BUTTON -->
                <button onclick="subscribeEmail()" style="
                    background:transparent;
                    border:none;
                    padding:5px;
                    margin:0;
                    cursor:pointer;
                    flex-shrink:0;
                ">
                    <i class="fa fa-bell"
                       style="
                            color:#38bdf8;
                            font-size:16px;
                            display:inline-block;
                            transition:0.3s;
                       "
                       onmouseover="this.style.transform='scale(1.2)'"
                       onmouseout="this.style.transform='scale(1)'"
                    ></i>
                </button>

            </div>
        </div>

    </div>

</footer>

<script>
function subscribeEmail() {
    let email = document.getElementById("subEmail").value.trim();

    if (email === "") {
        alert("Enter your email!");
        return;
    }

    alert("Subscribed successfully 🔔");
}
</script>