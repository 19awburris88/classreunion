<?php
// Handle form submission
$success = false;
$errors  = [];

if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['ritter_submit_nonce'] ) ) {
    if ( wp_verify_nonce( sanitize_text_field( $_POST['ritter_submit_nonce'] ), 'ritter_submit_form' ) ) {
        $name       = sanitize_text_field( $_POST['name'] ?? '' );
        $email      = sanitize_email( $_POST['email'] ?? '' );
        $city       = sanitize_text_field( $_POST['city'] ?? '' );
        $occupation = sanitize_text_field( $_POST['occupation'] ?? '' );
        $family     = sanitize_text_field( $_POST['family'] ?? '' );
        $fun_fact   = sanitize_text_field( $_POST['fun_fact'] ?? '' );
        $message    = sanitize_textarea_field( $_POST['message'] ?? '' );

        if ( ! $name )  $errors[] = 'Name is required.';
        if ( ! $email ) $errors[] = 'Email is required.';

        if ( empty( $errors ) ) {
            $admin_email = get_option( 'admin_email' );
            $subject     = "[Ritter '07 Reunion] New Registration: {$name}";
            $body        = "New reunion registration:\n\n";
            $body       .= "Name:       {$name}\n";
            $body       .= "Email:      {$email}\n";
            $body       .= "City:       {$city}\n";
            $body       .= "Occupation: {$occupation}\n";
            $body       .= "Family:     {$family}\n";
            $body       .= "Fun Fact:   {$fun_fact}\n\n";
            $body       .= "Message:\n{$message}\n";

            wp_mail( $admin_email, $subject, $body );
            $success = true;
        }
    }
}

get_header();
?>
<main style="padding-top:var(--nav-height)">

  <div class="page-header">
    <div class="badge badge-red" style="margin-bottom:20px">✦ Raider Roll Call ✦</div>
    <h1>REGISTER &amp; <span>SUBMIT</span></h1>
    <p>Register for the reunion, add yourself to the directory, and submit your photos.</p>
    <div class="red-line"></div>
  </div>

  <section class="section">
    <div style="max-width:700px;margin:0 auto">

      <?php if ( $success ) : ?>
        <div style="background:rgba(200,16,46,.1);border:1px solid rgba(200,16,46,.3);border-radius:10px;padding:32px;text-align:center;margin-bottom:48px">
          <div style="font-size:2.5rem;margin-bottom:12px">✅</div>
          <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:8px">YOU'RE IN!</h3>
          <p style="color:var(--silver)">Thanks for registering. We'll be in touch with details as we get closer to July 2027.</p>
        </div>
      <?php endif; ?>

      <?php if ( $errors ) : ?>
        <div style="background:rgba(200,16,46,.08);border:1px solid rgba(200,16,46,.25);border-radius:8px;padding:16px 20px;margin-bottom:24px">
          <?php foreach ( $errors as $err ) : ?>
            <div style="color:var(--cardinal-red);font-size:.9rem">⚠ <?php echo esc_html( $err ); ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="post" class="submit-form" novalidate>
        <?php wp_nonce_field( 'ritter_submit_form', 'ritter_submit_nonce' ); ?>

        <h3 style="font-family:var(--font-display);font-size:1.6rem;margin-bottom:24px;color:var(--cardinal-red)">ABOUT YOU</h3>

        <div class="grid-2" style="margin-bottom:16px">
          <div class="form-group">
            <label>Full Name *</label>
            <input type="text" name="name" placeholder="First Last" required>
          </div>
          <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" placeholder="you@example.com" required>
          </div>
        </div>

        <div class="grid-2" style="margin-bottom:16px">
          <div class="form-group">
            <label>City, State</label>
            <input type="text" name="city" placeholder="Indianapolis, IN">
          </div>
          <div class="form-group">
            <label>Occupation / Career</label>
            <input type="text" name="occupation" placeholder="What do you do?">
          </div>
        </div>

        <div class="grid-2" style="margin-bottom:16px">
          <div class="form-group">
            <label>Family Status</label>
            <input type="text" name="family" placeholder="Married, 2 kids">
          </div>
          <div class="form-group">
            <label>Maiden Name (if applicable)</label>
            <input type="text" name="maiden_name" placeholder="Your name back then">
          </div>
        </div>

        <div class="form-group" style="margin-bottom:16px">
          <label>Fun Fact / What You've Been Up To</label>
          <input type="text" name="fun_fact" placeholder="Something surprising about the last 20 years...">
        </div>

        <div class="grid-2" style="margin-bottom:16px">
          <div class="form-group">
            <label>LinkedIn URL</label>
            <input type="url" name="linkedin" placeholder="https://linkedin.com/in/...">
          </div>
          <div class="form-group">
            <label>Instagram Handle</label>
            <input type="text" name="instagram" placeholder="@yourhandle">
          </div>
        </div>

        <div class="divider" style="margin:32px 0"></div>

        <h3 style="font-family:var(--font-display);font-size:1.6rem;margin-bottom:24px;color:var(--cardinal-red)">ANYTHING ELSE?</h3>

        <div class="form-group" style="margin-bottom:24px">
          <label>Message / Notes / Shout-Outs</label>
          <textarea name="message" rows="5" placeholder="Anything you want us to know, shout-outs, memories, questions..."></textarea>
        </div>

        <div style="text-align:center;margin-top:8px">
          <button type="submit" class="btn btn-red" style="font-size:1rem;padding:16px 48px">
            Register for Reunion &rarr;
          </button>
          <p style="color:var(--silver);font-size:.8rem;margin-top:12px;line-height:1.5">
            Your info will be added to the class directory (visible to classmates only).<br>
            Photo uploads can be sent directly to the reunion email after registering.
          </p>
        </div>
      </form>

    </div>
  </section>

</main>
<?php get_footer(); ?>
