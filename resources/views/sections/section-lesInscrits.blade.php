<section class="elementor-section elementor-top-section elementor-element elementor-element-53761a7 elementor-section-full_width primarg_bg_color elementor-section-height-default elementor-section-height-default" data-id="53761a7" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
    <div class="title_sections center">
     <div><b><h3 style="font-size: 38px;line-height: 50px;font-weight: 700;color: #fff;font-family:Spartan, sans-serif !important;">Les inscrits</h3></b>
     <style>
         .header1{
            background: #00d2ff;  /* fallback for old browsers */
            background: -webkit-linear-gradient(to right, #3a7bd5, #00d2ff);  /* Chrome 10-25, Safari 5.1-6 */
            background: linear-gradient(to right, #3a7bd5, #00d2ff20); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */


            text-align: center;
            font-weight: bold;
            cursor: pointer;
            padding-top : 5px ;
            padding-bottom : 5px ;
            color : #f0f3f4 ;
         }
     </style>

    <div class="col-lg-12" style="margin-bottom : 20px" >

    <div class="header1" onclick="toggleBlock4()"  style="border: 1px solid #eaecf045;border-radius:5px;text-align:center" >Archives</div>
    <div class="file-list" id="file-list4" >
    <div class="card">
    <div class="card-header">
    <h3 class="card-title" style="color : #9f6e26"><b>Artistes ({{ $nbrArt }})</b></h3>


    </div>


    <div style="text-align:center; margin-top:20px; margin-bottom:20px;">
        <a href="/statistique">
            <button
                style="padding:10px 25px; font-size:18px; font-weight:bold;
                    background:#3a7bd5; color:white; border:none;
                    border-radius:8px; cursor:pointer;">
                Voir les statistiques
            </button>
        </a>

    </div>


   </div>
   </div>
    </div>
    </div>
    </div>
    <div class="elementor-container elementor-column-gap-default">
    <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-2b51c85" data-id="2b51c85" data-element_type="column">
    <div class="elementor-widget-wrap elementor-element-populated">
    <div class="elementor-element elementor-element-3acb908 elementor-widget elementor-widget-creote-subscribe-v1" data-id="3acb908" data-element_type="widget" data-widget_type="creote-subscribe-v1.default">
    </div>
    </div>
    </div>
    </div>
</section>
@include('DataTable')




