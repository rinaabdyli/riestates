document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('.btn').forEach(btn=>{
    btn.addEventListener('mouseenter', ()=> btn.style.transform = 'translateY(-3px)');
    btn.addEventListener('mouseleave', ()=> btn.style.transform = '');
  });

  // favorite toggle
  document.querySelectorAll('.favorite-toggle').forEach(btn=>{
    btn.addEventListener('click', function(e){
      e.preventDefault();
      const propId = this.dataset.id;
      fetch('/favorite_toggle.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'property_id=' + encodeURIComponent(propId)
      }).then(r=>r.json()).then(data=>{
        if (data.status === 'ok') {
          this.textContent = data.action === 'added' ? 'Heq nga të preferuarat' : 'Shto te të preferuarat';
        } else if (data.error) {
          alert(data.error);
        }
      }).catch(err=>alert('Gabim në lidhje'));
    });
  });
});

// Google Maps init (called by maps script in property page if API key provided)
function initMap(lat, lng, elId='map') {
  if (typeof google === 'undefined') return;
  const center = {lat: parseFloat(lat) || 42.6629, lng: parseFloat(lng) || 21.1655};
  const map = new google.maps.Map(document.getElementById(elId), {center, zoom: 14});
  new google.maps.Marker({position: center, map: map});
}
