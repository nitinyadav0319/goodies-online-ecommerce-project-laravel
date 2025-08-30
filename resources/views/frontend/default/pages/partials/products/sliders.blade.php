<style>

</style>

<div class="quickview-double-slider">
    @php
        if (!is_null($product->gallery_images)) {
            $galleryImages = explode(',', $product->gallery_images);
        } else {
            $galleryImages = [];
            $galleryImages[] = $product->thumbnail_image;
        }
    @endphp
    
    <div class="container">
        <div class="row">
            <div class="col-md-2">
                 @foreach ($galleryImages as $galleryImage)
                <div class="">
                    <img src="{{ uploadedAsset($galleryImage) }}?thumb"
                        alt="{{ $product->collectLocalization('name') }}" class="img-fluid mt-2">
                </div>
            @endforeach
                
       
            </div>
            
            
             <div class="col-md-10">
                 
                <div class="row">
                     @foreach ($galleryImages as $galleryImage)
                     <div class="col-md-6 newdj">
                          <img src="{{ uploadedAsset($galleryImage) }}" alt="{{ $product->collectLocalization('name') }}"
                        class="img-fluid zoomable">
                        
                     </div>
                     
                     
                     
                    
                    
                        @endforeach
                </div>
                
                 <div class="quickview-product-slider swiper">
                    <div class="swiper-wrapper">
                        @foreach ($galleryImages as $galleryImage)
                            <div class="swiper-slide text-center">
                             </div>
                        @endforeach
                    </div>
                 </div>
            </div>
             
        </div>
    </div>
    
    
    
    
   
    
    
   
    
</div>

<style>
.col-md-6.newdj img {

    background: #000000d4;
}
/*    body {*/
/*  margin: 0;*/
/*  overflow: hidden;*/
/*}*/

.image-container {
  position: relative;
  width: 100vw;
  height: 100vh;
  overflow: hidden;
}

.zoomable {
  cursor: pointer;
  transition: transform 0.3s ease-in-out;
}

.fullscreen {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  object-fit: contain;
  z-index: 9999;
  cursor: zoom-out;
}

</style>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function() {
  $(".zoomable").on("click", function() {
    $(this).toggleClass("fullscreen");
  });

  // Close fullscreen on 'Esc' key press
  $(document).on("keydown", function(e) {
    if (e.key === "Escape") {
      $(".fullscreen").removeClass("fullscreen");
    }
  });
});

</script>