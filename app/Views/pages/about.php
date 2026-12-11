<style>
   .responsive-images-group {
      min-height: 800px;
      position: relative;
   }

   .responsive-img-1 {
      position: absolute;
      top: 0;
      left: 0;
      width: 60%;
      border-radius: 50px 0 50px 0;
      z-index: 1;
   }

   .responsive-img-2 {
      position: absolute;
      top: 350px;
      right: 0;
      width: 60%;
      border-radius: 50px 0 50px 0;
      z-index: -2;
   }

   @media (max-width: 1199px) {
      .responsive-images-group {
         min-height: 650px;
      }

      .responsive-img-2 {
         top: 250px;
      }
   }

   @media (max-width: 767px) {
      .responsive-images-group {
         min-height: 400px;
      }

      .responsive-img-2 {
         top: 150px;
      }
   }

   @media (max-width: 480px) {
      .responsive-images-group {
         min-height: 300px;
      }

      .responsive-img-2 {
         top: 100px;
      }
   }
</style>
<!-- breadcrumb-area-start -->
<div class="tv-breadcrumb-area tv-breadcrumb-overlay tv-breadcrumb-ptb z-index-1 fix p-relative"
   data-background="assets/img/breadcrumb/nosotros.png">
   <div class="container">
      <div class="row">
         <div class="col-lg-12">
            <div class="tv-breadcrumb-content z-index-1 text-center">
               <div class="tv-breadcrumb-title-box">
                  <h3 class="tv-breadcrumb-title tv-spltv-text tv-spltv-in-right">Nosotros</h3>
               </div>
               <div class="tv-breadcrumb-list-wrap">
                  <div class="tv-breadcrumb-list">
                     <span><a href="<?= APP_URL ?>/home">Home</a></span>
                     <span class="dvdr">
                        <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path
                              d="M4.47698 6.00058L0.352151 10.1253L1.53065 11.3038L6.83398 6.00058L1.53065 0.697266L0.352151 1.87577L4.47698 6.00058Z"
                              fill="#00aae6" />
                        </svg>
                     </span>
                     <i>Nosotros</i>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- breadcrumb-area-end -->

<!-- about-area-start -->
<div class="tv-about-area z-index-1 p-relative pt-130 pb-130 white-bg">
   <div class="container">
      <div class="row align-items-start">
         <!-- LEFT COLUMN -->
         <div class="col-xl-6 col-lg-6 pr-40">
            <div class="tv-section-title-box">
               <span class="tv-section-subtitle tv-spltv-text tv-spltv-in-right">Nosotros</span>
               <h4 class="tv-section-title pb-20 tv-spltv-text tv-spltv-in-right">Qué defendemos</h4>
               <p class="tv-section">Impulsamos un <strong>mercado abierto, competitivo y formalmente
                     regulado</strong>, donde quienes invierten, cumplen con sus obligaciones y
                  encuentran las condiciones para crecer. Entendemos la regulación como
                  una herramienta de desarrollo: protege a los usuarios, promueve la
                  <strong>competencia leal</strong> y combate el trabajo informal. Las empresas de
                  AECA Última Milla responden a ese desafío con <strong>inversión en infraestructura,
                     automatización e inteligencia artificial</strong>, desarrollando capacidades
                  operativas a la altura de los estándares logísticos más exigentes del
                  mundo. Trabajamos para crear una industria comprometida con la calidad
                  de vida en nuestras ciudades: operadores que reducen su huella
                  ambiental, optimizan sus rutas y construyen una <strong>logística urbana más
                     limpia y más humana.</strong>
               </p>
            </div>
            <br>
            <div class="tv-section-title-box">
               <h4 class="tv-section-title pb-20 tv-spltv-text tv-spltv-in-right">Qué hacemos</h4>

               <p class="tv-section">Desde hace más de veinte años trabajamos de manera sistemática para
                  entender y comunicar la realidad del mercado. </p>

               <p class="tv-section"><strong>Somos el canal institucional de diálogo con el organismo
                     regulador.</strong>Participamos activamente en los espacios de debate regulatorio,
                  aportando la experiencia acumulada del sector privado organizado.
                  Gestionamos temas normativos y legales para que nuestros asociados
                  operen con respaldo, previsibilidad y representación.</p>

               <p class="tv-section"><strong>Producimos anualmente un informe estadístico del sector postal
                     argentino</strong>con continuidad histórica, y <strong> desarrollamos índices de costos
                     homolagados por la UTN</strong>
                  diferenciados por tipo de servicio —postales y
                  de última milla— que son referencia para operadores y organismos
                  reguladores. Este trabajo sostenido durante dos décadas es uno de los
                  activos más valiosos que ponemos al servicio del sector y de la política
                  pública.</p>
               <p class="tv-section"><strong>Desarrollamos colectivamente propuestas formativas con
                     instituciones académicas de primer nivel,</strong>creando programas
                  específicos para el sector y participando en el diseño de carreras
                  universitarias orientadas a la logística. <strong> La educación es
                     nuestra apuesta de largo plazo. </strong> Ninguna inversión en
                  tecnología tiene sentido sin el capital humano que la hace posible.</p>
            </div>

            <div class="mb-40 mt-40">
               <img loading="lazy" src="assets/img/about/about3.jpg" alt=""
                  style="width: 100%; border-radius: 50px 0 50px 0;">
            </div>
         </div>

         <!-- RIGHT COLUMN -->
         <div class="col-xl-6 col-lg-6 pl-40">
            <div class="tv-about-images-group responsive-images-group p-relative">
               <img loading="lazy" src="assets/img/about/about1.jpg" alt="Diplomatura" class="responsive-img-1">
               <img loading="lazy" src="assets/img/about/about2.png" alt="AECAUM" class="responsive-img-2">
            </div>

            <br>
            <div class="tv-section-title-box mb-40 mt-60">
               <h4 class="tv-section-title pb-20 tv-spltv-text tv-spltv-in-right" style="color: #0b3d91;">Por qué
                  importa
               </h4>
               <p class="tv-section" style="color: #777;">
                  Lo que transportan nuestras empresas socias no son solo paquetes y sobres. Impulsan oportunidades,
                  generan empleo, dinamizan el comercio argentino. <strong>Somos actores estratégicos de la economía
                     en
                     su dimensión más cotidiana y más global al mismo tiempo,</strong> y esa responsabilidad nos
                  obliga
                  a estar siempre un paso adelante: anticipando cambios, formando profesionales, produciendo
                  información
                  de calidad y construyendo una industria cada vez más sólida, eficiente y comprometida con el
                  desarrollo del país y la calidad de quienes lo habitan.
               </p>
            </div>

            <div class="p-relative mt-60 text-end d-flex justify-content-end align-items-center">
               <img loading="lazy" src="assets/img/about/about4.jpg" alt=""
                  style="width: 55%; border-radius: 50px 0 50px 0;">
            </div>
         </div>
      </div>
   </div>
</div>
<!-- about-area-end -->

<!-- counter-area-start -->
<div class="tv-counter-area pb-130">
   <div class="container">
      <div class="row justify-content-center align-items-center">
         <div class="col-lg-3 col-xl-3 col-md-6 wow itfadeUp" data-wow-duration=".9s" data-wow-delay=".3s">
            <div class="single-couter-wrap mt-60 d-flex align-items-center justify-content-center">
               <div class="inner">
                  <h5><span class="purecounter" data-purecounter-duration="0" style="font-weight: 800 !important;"
                        data-purecounter-end="43">43</span>%</h5>
                  <h6 style="font-weight: 800 !important;">del volumen total de paquetería</h6>
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-xl-3 col-md-6 wow itfadeUp" data-wow-duration=".9s" data-wow-delay=".5s">
            <div class="single-couter-wrap  d-flex align-items-center justify-content-center">
               <div class="inner2">
                  <h5>+<span class="purecounter" data-purecounter-duration="0" style="font-weight: 800 !important;"
                        data-purecounter-end="22">22</span></h5>
                  <h6 style="font-weight: 800 !important;">Años de trayectoria institucional</h6>
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-xl-3 col-md-6 wow itfadeUp" data-wow-duration=".9s" data-wow-delay=".7s">
            <div class="single-couter-wrap mt-60 d-flex align-items-center justify-content-center">
               <div class="inner">
                  <h5 style="font-size: 60px; ">+<span class="purecounter" data-purecounter-duration="0"
                        data-purecounter-end="10000" data-purecounter-separator="."
                        style="font-weight: 800 !important;">10.000</span></h5>
                  <h6 style="font-weight: 800 !important;">Empleados directos representados</h6>
               </div>
            </div>
            <br>
         </div>
         <div class="col-lg-3 col-xl-3 col-md-6 wow itfadeUp" data-wow-duration=".9s" data-wow-delay=".9s">
            <div class="single-couter-wrap d-flex align-items-center justify-content-center">
               <div class="inner2">
                  <h5 style="font-size: 65px;">+<span class="purecounter" data-purecounter-duration="0"
                        data-purecounter-end="1300" data-purecounter-separator="."
                        style="font-weight: 800 !important;">1.300</span></h5>
                  <h6 style="font-weight: 800 !important;">Participantes<br> capacitados</h6>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- counter-area-end -->

<!-- team-area-start -->
<div class="tv-team-area pt-130 pb-130 section-bg footer-bg" style="background-color: #c2e6f3">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-xl-5 col-lg-5 col-12">
            <div class="tv-team-slider-area">
               <div class="swiper-container tv-team-slide-active">
                  <div class="swiper-wrapper ">
                     <div class="swiper-slide">
                        <div class="single-team-item">
                           <img loading="lazy" src="assets/img/team/Marcelo.png" alt="">
                           <div class="team-social">
                              <a href="#"><i class="ti ti-brand-linkedin"></i></a>
                              <a href="#"><i class="ti ti-brand-x"></i></a>
                           </div>
                           <div class="team-content d-flex justify-content-between align-items-center">
                              <div>
                                 <h2 class="team-name"><a href="team-details.html">Sr. Marcelo Wirth</a>
                                 </h2>
                                 <p class="designation">Presidente</p>
                                 <p class="designation"><strong>URBANO EXPRESS ARGENTINA S.A</strong></p>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="swiper-slide">
                        <div class="single-team-item">
                           <img loading="lazy" src="assets/img/team/Sr Walter.png" alt="">
                           <div class="team-social">
                              <a href="#"><i class="ti ti-brand-linkedin"></i></a>
                              <a href="#"><i class="ti ti-brand-x"></i></a>
                           </div>
                           <div class="team-content d-flex justify-content-between align-items-center">
                              <div>
                                 <h2 class="team-name"><a href="team-details.html">Sr. Walter Santagatti
                                    </a>
                                 </h2>
                                 <p class="designation">Vicepresidente 1º</p>
                                 <p class="designation"><strong>CORREO ANDREANI S.A.</strong></p>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="swiper-slide">
                        <div class="single-team-item">
                           <img loading="lazy" src="assets/img/team/Arq. Diego.png" alt="">
                           <div class="team-social">
                              <a href="#"><i class="ti ti-brand-linkedin"></i></a>
                              <a href="#"><i class="ti ti-brand-x"></i></a>
                           </div>
                           <div class="team-content d-flex justify-content-between align-items-center">
                              <div>
                                 <h2 class="team-name"><a href="team-details.html">Arq. Diego M. Cash</a>
                                 </h2>
                                 <p class="designation">Vicepresidente 2°</p>
                                 <p class="designation"><strong>ESETECE S.A.</strong></p>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-xl-7 col-lg-7 col-12 order-md-0">
            <div class="tv-team-right-area">
               <div class="tv-section-title-box mb-40">
                  <span class="tv-section-subtitle tv-spltv-text tv-spltv-in-right">Nuestras
                     Autoridades</span>
                  <h4 class="tv-section-title pb-20 tv-spltv-text tv-spltv-in-left"
                     style="color: white !important; font-size: 45px;">Liderazgo Estratégico
                  </h4>
                  <p>Conocé a los líderes que representan y potencian los intereses
                     de la última milla en Argentina, impulsando el crecimiento y la
                     competitividad de todo el sector</p>
               </div>
               <div class="tv-team-arrow-box d-flex justify-content-md-end">
                  <div>
                     <div class="it-fade-anim" data-fade-from="top" data-ease="bounce" data-delay=".7">
                        <a href="<?= APP_URL ?>/team" class="tv-btn-icon"
                           style="background: #00a3e0; color: #fff; border-radius: 50%; width: 64px; height: 64px; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(0, 163, 224, 0.25);">
                           <i class="ti ti-plus"></i>
                        </a>
                     </div>
                  </div>
               </div>
               <div class="tv-team-pagination d-flex">
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- team-area-end -->