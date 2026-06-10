<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">
  <section style="min-height:70vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:80px 40px">
    <div>
      <div style="font-family:var(--font-display);font-size:clamp(6rem,20vw,14rem);color:var(--cardinal-red);line-height:1;opacity:.3">404</div>
      <h1 style="font-family:var(--font-display);font-size:clamp(2rem,6vw,4rem);margin-bottom:16px;margin-top:-20px">PAGE NOT FOUND</h1>
      <p style="color:var(--silver);font-size:1.05rem;margin-bottom:40px;max-width:420px;margin-left:auto;margin-right:auto;line-height:1.6">
        Looks like this page transferred schools. Let's get you back on the right track.
      </p>
      <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-red">Back Home</a>
        <a href="<?php echo esc_url( home_url( '/directory' ) ); ?>" class="btn btn-outline">Find Classmates</a>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
