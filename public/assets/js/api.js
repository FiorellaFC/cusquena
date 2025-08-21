// public/assets/js/api.js
async function api(url, opts={}){
  opts.headers = Object.assign({'Content-Type':'application/json'}, opts.headers||{});
  const res = await fetch(url, opts);
  try { return await res.json(); } catch(e){ return {error:'Respuesta no JSON'} }
}
async function logout(){
  await api('/api/logout', {method:'POST'});
  localStorage.removeItem('user');
  location.href='index.html';
}
