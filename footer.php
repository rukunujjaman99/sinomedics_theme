<!-- FOOTER -->
<footer class="footer-main">
  <div class="container">
    <div class="row g-5">

      <!-- Brand -->
      <div class="col-lg-4">
        <div class="footer-brand">
          <div class="footer-brand-name">
            <?php echo esc_html(get_theme_mod('footer_brand_name')); ?>
          </div>
          <div class="footer-brand-sub">
            <?php echo esc_html(get_theme_mod('footer_brand_sub')); ?>
          </div>
        </div>

        <p class="footer-desc">
          <?php echo esc_html(get_theme_mod('footer_description')); ?>
        </p>

        <!-- Social -->
        <div class="footer-social">
          <?php
          $socials = ['facebook', 'twitter', 'linkedin', 'whatsapp', 'youtube'];

          foreach ($socials as $social) :
              $url = get_theme_mod("footer_social_$social");
              if ($url) :
          ?>
              <a href="<?php echo esc_url($url); ?>" target="_blank">
                <i class="bi bi-<?php echo $social; ?>"></i>
              </a>
          <?php endif; endforeach; ?>
        </div>
      </div>

      <!-- Services -->
      <div class="col-6 col-lg-2">
        <h5 class="footer-heading">Services</h5>
        <ul class="footer-links">

          <?php for ($i = 1; $i <= 6; $i++) :
              $item = get_theme_mod("footer_service_$i");
              if ($item) :
                  list($url, $text) = array_pad(explode('|', $item), 2, '');
          ?>
            <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($text); ?></a></li>
          <?php endif; endfor; ?>

        </ul>
      </div>

      <!-- Explore -->
      <div class="col-6 col-lg-2">
        <h5 class="footer-heading">Explore</h5>
        <ul class="footer-links">

          <?php for ($i = 1; $i <= 6; $i++) :
              $item = get_theme_mod("footer_explore_$i");
              if ($item) :
                  list($url, $text) = array_pad(explode('|', $item), 2, '');
          ?>
            <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($text); ?></a></li>
          <?php endif; endfor; ?>

        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-4">
        <h5 class="footer-heading">Get in Touch</h5>

        <div class="footer-contact-item">
          <i class="bi bi-geo-alt-fill"></i>
          <div class="footer-contact-text">
            <?php echo nl2br(esc_html(get_theme_mod('footer_address'))); ?>
          </div>
        </div>

        <div class="footer-contact-item">
          <i class="bi bi-telephone-fill"></i>
          <div class="footer-contact-text">
            <?php echo nl2br(esc_html(get_theme_mod('footer_phone'))); ?>
          </div>
        </div>

        <div class="footer-contact-item">
          <i class="bi bi-envelope-fill"></i>
          <div class="footer-contact-text">
            <?php echo nl2br(esc_html(get_theme_mod('footer_email'))); ?>
          </div>
        </div>

        <div class="footer-contact-item">
          <i class="bi bi-whatsapp"></i>
          <div class="footer-contact-text">
            <?php echo esc_html(get_theme_mod('footer_whatsapp')); ?>
          </div>
        </div>
      </div>

    </div>

    <!-- Bottom -->
    <div class="footer-bottom">
      <div class="d-flex justify-content-between flex-wrap gap-3">

        <div class="copyright">
        <p>  <?php echo esc_html(get_theme_mod('footer_copyright')); ?></p>
        </div>

        <div class="d-flex gap-3">
          <a href="#">Privacy</a>
          <a href="#">Terms</a>
         
        </div>

      </div>
    </div>

  </div>
</footer>

<!-- AI CHATBOT WIDGET -->
<div class="ai-widget">
  <div class="ai-chat-panel" id="aiChatPanel">
    <div class="ai-chat-header">
      <div class="ai-avatar"><i class="bi bi-robot"></i></div>
      <div>
        <div class="ai-name">SinoMed AI Assistant</div>
        <div class="ai-status">● Online now</div>
      </div>
    </div>

    <div class="ai-chat-messages" id="aiMessages">
      <div class="ai-msg-bot">Hello! I'm your AI Medical Tourism Assistant. I can help you find the right hospital, doctor, or treatment in China. How can I assist you today?</div>
    </div>

    <div class="ai-quick-actions">
      <button class="ai-quick-btn" onclick="sendQuick('Find hospitals for cancer treatment')">🏥 Cancer Treatment</button>
      <button class="ai-quick-btn" onclick="sendQuick('How do I get a medical visa for China?')">🛂 Medical Visa</button>
      <button class="ai-quick-btn" onclick="sendQuick('Book a telemedicine consultation')">📹 Telemedicine</button>
      <button class="ai-quick-btn" onclick="sendQuick('What is the cost of treatment in China?')">💰 Cost Guide</button>
    </div>

    <div class="ai-chat-input-wrap">
      <input type="text" class="ai-chat-input" id="aiInput" placeholder="Ask me anything..." onkeypress="if(event.key==='Enter')sendMsg()">
      <button class="ai-send-btn" onclick="sendMsg()"><i class="bi bi-send-fill"></i></button>
    </div>
  </div>

  <button class="ai-chat-toggle" onclick="toggleChat()" id="chatToggle" title="Chat with AI Assistant">
    <i class="bi bi-robot"></i>
  </button>
</div>

<!-- Scroll to Top -->
<button class="scroll-top" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
  <i class="bi bi-chevron-up"></i>
</button>

<?php wp_footer(); ?>