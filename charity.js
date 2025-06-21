document.addEventListener('DOMContentLoaded',()=>{
  const images = document.querySelectorAll('slider');
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');

  let currentIndex = 0;
  function showImage(index){
    images.forEach((img) => {
      img.classList.remove('active');
    });

    if(index >= images.length){
      currentIndex = 0;
    }else if(index < 0){
      currentIndex = images.length - 1;
    }else{
      currentIndex = index;
    }
    images[currentIndex].classList.add('active');
  }
})