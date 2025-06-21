function showForm(formId){
  document.getElementById('Sign').classList.remove('active');
  document.getElementById('Register').classList.remove('active');
  document.getElementById(formId).classList.add('active');

}
