  </main>

  <!-- Modern Centered Confirmation Modal -->
  <div id="confirm-modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.25s ease;">
    <div style="background: #ffffff; border-radius: 16px; padding: 30px; max-width: 420px; width: 90%; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); text-align: center; transform: scale(0.9); transition: transform 0.25s ease;">
      <div style="width: 56px; height: 56px; background: #FEF2F2; color: #EF4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; font-size: 24px;">
        ⚠️
      </div>
      <h3 style="font-size: 18px; font-weight: 800; color: #0F172A; margin-bottom: 10px;">Are you sure?</h3>
      <p id="confirm-modal-message" style="font-size: 14px; color: #64748B; line-height: 1.6; margin-bottom: 24px; padding: 0 10px;">This action cannot be undone.</p>
      <div style="display: flex; gap: 12px; justify-content: center;">
        <button id="confirm-modal-cancel" style="flex: 1; padding: 12px 20px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #475569; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">Cancel</button>
        <button id="confirm-modal-submit" style="flex: 1; padding: 12px 20px; border-radius: 8px; border: none; background: #EF4444; color: #FFFFFF; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">Delete</button>
      </div>
    </div>
  </div>

  <script>
    // Global Modern Confirmation Dialog
    window.confirmDelete = function(message, onConfirm) {
      const overlay = document.getElementById('confirm-modal-overlay');
      const box = overlay.firstElementChild;
      const msgEl = document.getElementById('confirm-modal-message');
      const cancelBtn = document.getElementById('confirm-modal-cancel');
      const submitBtn = document.getElementById('confirm-modal-submit');

      msgEl.textContent = message;
      overlay.style.display = 'flex';
      
      // Trigger reflow for animations
      setTimeout(() => {
        overlay.style.opacity = '1';
        box.style.transform = 'scale(1)';
      }, 10);

      const hide = () => {
        overlay.style.opacity = '0';
        box.style.transform = 'scale(0.9)';
        setTimeout(() => {
          overlay.style.display = 'none';
        }, 250);
      };

      // Clean up previous event listeners
      const newCancel = cancelBtn.cloneNode(true);
      const newSubmit = submitBtn.cloneNode(true);
      cancelBtn.parentNode.replaceChild(newCancel, cancelBtn);
      submitBtn.parentNode.replaceChild(newSubmit, submitBtn);

      newCancel.addEventListener('click', () => {
        hide();
      });

      newSubmit.addEventListener('click', () => {
        hide();
        if (typeof onConfirm === 'function') {
          onConfirm();
        }
      });
    };
  </script>
</body>
</html>
