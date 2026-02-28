<script src="js/handleContactSubmit.js"></script>

<div class="main-content">
        <section>
            <h3>Send a Message</h3>
            <form id="contactForm" action="#" method="post" style="display:flex;flex-direction:column;gap:10px;max-width:600px;margin:0 auto;">
                <input type="text" name="name" placeholder="Your name" required style="padding:10px;border-radius:6px;border:1px solid rgba(0,0,0,0.2);">
                <input type="email" name="email" placeholder="Your email" required style="padding:10px;border-radius:6px;border:1px solid rgba(0,0,0,0.2);">
                <textarea name="message" placeholder="Message" rows="6" required style="padding:10px;border-radius:6px;border:1px solid rgba(0,0,0,0.2);"></textarea>
                <div style="display:flex;justify-content:center;">
                    <button type="submit" style="padding:10px 18px;border-radius:8px;border:none;background:#000050;color:white;cursor:pointer;font-family: cursive;">Send</button>
                </div>
            </form>
        </section>

        <section style="margin-top:20px;">
            <h3>Other Ways to Reach Us</h3>
            <p>Phone: <a href="tel:+359895541296">+359895541296</a></p>
            <p>Address: 123 New York, New York</p>
        </section>
    </div>

    <script>handleContactSubmit(event)</script>

</div>