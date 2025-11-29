<?php
$page_title='Inicio';
require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/db.php'; require_once __DIR__.'/../lib/cart.php';
include __DIR__.'/partials/header.php';
$pdo=db();
$q=trim($_GET['q']??''); $cat_id=isset($_GET['cat'])?(int)$_GET['cat']:0;
$cats=$pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();
$promos=$pdo->query("SELECT id,name,description,image_url,discount_percent FROM promotions WHERE is_active=1 ORDER BY id DESC")->fetchAll();
$sql="SELECT p.*,c.name as category FROM products p LEFT JOIN categories c ON c.id=p.category_id"; $where=[];$params=[];
if($q!==''){ $like='%'.$q.'%'; $where[]="(p.name LIKE ? OR p.sku LIKE ? OR p.brand LIKE ?)"; $params=[$like,$like,$like]; }
if($cat_id>0){ $where[]="p.category_id=?"; $params[]=$cat_id; }
if($where){ $sql.=' WHERE '.implode(' AND ',$where); }
$sql.=" ORDER BY p.id DESC LIMIT 12"; $st=$pdo->prepare($sql); $st->execute($params); $items=$st->fetchAll();
?>
<div class="hero">
  <aside class="sidebar">
    <div class="promo-section">
      <div class="promo-header">
        <div>
          <h3>Promociones activas</h3>
          <p class="muted" style="margin:4px 0 0">Combos exclusivos y descuentos para mantener tu taller siempre en marcha.</p>
        </div>
        <?php if($promos && count($promos)>1): ?>
        <div class="promo-controls">
          <button type="button" class="promo-control" data-promo-dir="-1" aria-label="Promoción anterior">‹</button>
          <button type="button" class="promo-control" data-promo-dir="1" aria-label="Promoción siguiente">›</button>
        </div>
        <?php endif; ?>
      </div>
      <?php if($promos): ?>
      <div class="promo-carousel" id="promoCarousel">
        <?php foreach($promos as $idx=>$p): ?>
          <article class="promo-card<?= $idx===0?' active':'' ?>" aria-hidden="<?= $idx===0?'false':'true' ?>">
            <div class="promo-media">
              <?php if(!empty($p['image_url'])): ?>
                <img src="<?= url($p['image_url']) ?>" alt="">
              <?php else: ?>
                <div class="promo-placeholder">Promo <?= (int)$p['id'] ?></div>
              <?php endif; ?>
            </div>
            <div class="promo-body">
              <h4><?= h($p['name']) ?></h4>
              <p class="muted" style="margin:6px 0 10px"><?= h($p['description']) ?></p>
              <?php if($p['discount_percent']>0): ?><span class="badge">Hasta <?= (float)$p['discount_percent'] ?>% DSCTO</span><?php endif; ?>
              <div style="margin-top:12px"><a class="btn primary" href="<?= url('promo_add.php?pid='.(int)$p['id'].'&return='.urlencode($_SERVER['REQUEST_URI'])) ?>">Agregar promo</a></div>
            </div>
            </article>
        <?php endforeach; ?>
      </div>
      <?php else: ?>
        <div class="card" style="margin-top:12px">No hay promociones activas en este momento.</div>
      <?php endif; ?>
    </div>
    <script>
      (function(){
        const carousel=document.getElementById('promoCarousel');
        if(!carousel) return;
        const cards=Array.from(carousel.querySelectorAll('.promo-card'));
        if(cards.length===0) return;
        let index=0;
        const controls=document.querySelectorAll('[data-promo-dir]');
        const setActive=(nextIndex)=>{
          cards.forEach((card,idx)=>{
            const isActive=idx===nextIndex;
            card.classList.toggle('active',isActive);
            card.setAttribute('aria-hidden',isActive?'false':'true');
          });
          index=nextIndex;
        };
        setActive(0);
        const advance=(dir=1)=>{
          const next=(index+dir+cards.length)%cards.length;
          setActive(next);
        };
        let timer=null;
        const start=()=>{
          if(cards.length<2) return;
          clearInterval(timer);
          timer=setInterval(()=>advance(1),3000);
        };
        const pause=()=>{ if(timer) clearInterval(timer); };
        controls.forEach(btn=>{
          btn.addEventListener('click',()=>{
            const dir=parseInt(btn.getAttribute('data-promo-dir'),10);
            advance(dir);
            start();
          });
        });
        carousel.addEventListener('mouseenter',pause);
        carousel.addEventListener('focusin',pause);
        carousel.addEventListener('mouseleave',start);
        carousel.addEventListener('focusout',start);
        start();
      })();
    </script>
    <hr>
    <h3>Categorías</h3>
    <ul class="list-unstyled p-0 m-0" style="margin:6px 0">
      <li><a href="<?= url('index.php') ?>" class="badge">Todas</a></li>
      <?php foreach($cats as $c): ?><li style="margin-top:6px"><a class="badge" href="<?= url('index.php?cat='.(int)$c['id']) ?>"><?= h($c['name']) ?><?= $cat_id===(int)$c['id']?' ★':'' ?></a></li><?php endforeach; ?>
    </ul>
  </aside>
  <section>
    <div class="card" style="margin-bottom:12px">
      <form class="d-flex flex-column flex-md-row gap-3 align-items-md-center w-100" action="index.php" method="get">
        <input class="input" type="text" name="q" placeholder="Buscar por pieza, marca o código OEM…" value="<?= h($q) ?>"><?php if($cat_id): ?><input type="hidden" name="cat" value="<?= (int)$cat_id ?>"><?php endif; ?>
        <button class="btn primary px-4">Buscar</button>
      </form>
    </div>
    <div class="grid">
      <?php foreach($items as $p): ?>
      <div class="card product-card">
        <div class="product-img">
          <?php if(!empty($p['image_url'])): ?><img src="<?= url($p['image_url']) ?>" alt="" style="max-width:100%;max-height:100%;object-fit:contain;border-radius:8px"><?php else: ?><?= h($p['sku']) ?><?php endif; ?>
        </div>
        <h3><?= h($p['name']) ?></h3>
        <div class="muted"><?= h($p['brand']) ?> · <?= h($p['category']??'Sin categoría') ?></div>
        <div class="price"><?= money($p['price']) ?></div>
        <?php if(current_user() && current_user()['role']!=='admin'): ?>
          <form action="cart_add.php" method="post" class="row" style="gap:8px;margin-top:8px">
            <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
            <input type="hidden" name="return" value="<?= h($_SERVER['REQUEST_URI']) ?>">
            <input class="input" type="number" name="qty" min="1" value="1" style="max-width:90px">
            <button class="btn primary" type="submit">Añadir</button>
          </form>
        <?php else: ?><div class="muted" style="margin-top:8px">Inicia sesión para comprar.</div><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>
<div class="section card" id="quienessomos"><h2>¿Quiénes somos?</h2><p>Somos <?= h(COMPANY_NAME) ?>, especialistas en repuestos automotrices para Lima Norte. Atendemos a talleres y particulares con stock inmediato y asesoría experta.</p></div>
<div class="section card" id="politicas"><h2>Políticas</h2><p><strong>Ventas:</strong> precios en soles; stock sujeto a confirmación.</p><p><strong>Cambios/Devoluciones:</strong> 7 días con boleta/factura y sin uso.</p><p><strong>Privacidad:</strong> tus datos se usan solo para atención y entrega.</p></div>
<div class="section card claims" id="reclamos">
  <div class="claims-content">
    <div>
      <h2>Libro de reclamaciones</h2>
      <p class="muted">Antes de registrar un reclamo, revisa nuestras <a href="#politicas">políticas de atención</a> para conocer plazos, cobertura y requisitos.</p>
      <ul>
        <li>Resolvemos cada caso con seguimiento personalizado.</li>
        <li>Respuesta en horario laboral máximo 24&nbsp;horas.</li>
        <li>Canal digital disponible todos los días.</li>
      </ul>
    </div>
    <div class="claims-action">
      <div class="claims-bubble">¿Necesitas ayuda con tu pedido?<br><strong>Estamos listos para escucharte.</strong></div>
      <a class="btn whatsapp" href="<?= wa_link('Hola, necesito registrar un reclamo sobre mi compra en '.COMPANY_NAME) ?>" target="_blank" rel="noopener">Contactar por WhatsApp</a>
      <small class="muted">Un asesor responderá y registrará tu reclamo de manera formal.</small>
    </div>
  </div>
</div>
<?php include __DIR__.'/partials/footer.php'; ?>