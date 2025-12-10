@vite([
  'resources/css/fonts/style.css',
  'resources/css/main/style.css',
  'resources/css/elements/basket/style.css',
])
@include('elements.buttons.close.index')
<div class="css-basket-body">
  <div class="css-main-container-td css-main-white-space-normal">
    <div class="content-wrapper">
      <div class="css-basket-grid">

        <div class="css-basket-card">
          <h1>@lang('basket.your_basket')</h1>
          <p class="css-basket-lead">@lang('basket.heck_goods')</p>

          <div id="cart" class="css-basket-cart-list">
            <!-- items will be injected here -->
          </div>

          <div class="css-basket-button-container">
            <button id="continue" class="css-basket-button css-basket-secondary">@lang('basket.continue_shopping')</button>
            <button id="clear" class="css-basket-button css-basket-background-color-red">@lang('basket.clear')</button>
          </div>
        </div>

        <aside class="css-basket-card css-basket-summary">
          <h3>@lang('basket.payment')</h3>
          <div class="css-basket-summary-row"><span>@lang('basket.result_between')</span><span id="subtotal">0 ₽</span></div>
          <div class="css-basket-summary-row"><span>@lang('basket.delivery')</span><span id="shipping">—</span></div>
          <div class="css-basket-summary-row"><span>@lang('basket.discount')</span><span id="discount">0 ₽</span></div>
          <div class="css-basket-summary-row css-basket-total"><span>@lang('basket.result')</span><span id="total">0 ₽</span></div>

          <div class="css-basket-coupon">
            <input id="coupon" placeholder="@lang('basket.promo_type')" />
            <button id="applyCoupon" class="css-basket-button css-basket-secondary">@lang('basket.acepted')</button>
          </div>

          <div class="css-main-margin-top-10">
            <button id="checkout" class="css-basket-button css-main-width-100">@lang('basket.order_place')</button>
          </div>

          <p class="css-basket-annotation">@lang('basket.waranty')</p>
        </aside>

      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
// Простая модель товара (в реальном проекте данные придут с сервера)
const initialCart = [
  {id:1,name:'Беспроводные наушники XYZ1',price:4990,qty:1,sku:'H-XYZ',img:''},
  {id:3,name:'Беспроводные наушники XYZ2',price:4990,qty:1,sku:'H-XYZ',img:''},
  {id:5,name:'Беспроводные наушники XYZ3',price:4990,qty:1,sku:'H-XYZ',img:''},
  {id:6,name:'Беспроводные наушники XYZ4',price:4990,qty:1,sku:'H-XYZ',img:''},
  {id:7,name:'Беспроводные наушники XYZ5',price:4990,qty:1,sku:'H-XYZ',img:''},
  {id:8,name:'Беспроводные наушники XYZ6',price:4990,qty:1,sku:'H-XYZ',img:''},
  {id:9,name:'Беспроводные наушники XYZ7',price:4990,qty:1,sku:'H-XYZ',img:''},
  {id:77,name:'Беспроводные наушники XYZ8',price:4990,qty:1,sku:'H-XYZ',img:''},
  {id:2,name:'Кофейная кружка «Утро»7',price:890,qty:2,sku:'MUG-01',img:''}
];

class Basket{
  
  constructor(){
    this.systemSettings = {
      'cart':[],
      'coupon':null,
      'cartName':'cart_v1',
      'promo':'SAVE10'
    };

    this.initial();
    this.eventWatch();
  }

  initial()
  {
    this.systemSettings.cart = JSON.parse(localStorage.getItem(this.systemSettings.cartName)) || initialCart.slice();
    // initial render
    this.reset(this.systemSettings.cartName);
    this.render();    
  }

  eventWatch()
  {
    this.id('clear').addEventListener('click',()=>{ 
        if(confirm("{{__('basket.clear')}}?")){
          this.systemSettings.cart = [];
          this.save(this.systemSettings.cartName);
          this.render();
        } 
    });

    this.id('continue').addEventListener('click',()=>{ 
      alert("{{__('basket.redirect_to_goods')}}");
    });

    this.id('applyCoupon').addEventListener('click', ()=>{
      const code = this.id('coupon').value.trim().toUpperCase();
      if(!code){ alert("{{__('basket.promo_type')}}"); return; }
      // простая логика промокода
      if(code === this.systemSettings.promo){
        this.systemSettings.coupon = this.systemSettings.promo; 
        alert("{{__('basket.promo_accepted')}}");
      }else{
        this.systemSettings.coupon = null;
        alert("{{__('basket.promo_invalid')}}");
      }
      this.render();
    });

    this.id('checkout').addEventListener('click',()=>{

      if(this.systemSettings.cart.length === 0){
        alert("{{__('basket.empty')}}");
        return; 
      }
      
      // Здесь должен быть переход к форме оформления
      alert('{{__("basket.order_placing")}}:\n' + 
        JSON.stringify(
          {cart: this.systemSettings.cart, summary: this.calc()}, 
          null, 
          2
        )
      );
    });

    // --- Events ---
    document.addEventListener('click', (e) => {
      const t = e.target;
      if(t.matches('[data-action="minus"]')){
        const id = +t.dataset.id; this.changeQty(id, -1);
      }
      if(t.matches('[data-action="plus"]')){
        const id = +t.dataset.id; this.changeQty(id, +1);
      }
      if(t.matches('.css-basket-remove')){
        const id = +t.dataset.id; this.removeItem(id);
      }
    });

    document.addEventListener('input', (e) => {
      const t = e.target;
      if(t.matches('input[type="number"][data-id]')){
        const id = +t.dataset.id; this.setQty(id, Math.max(1, Math.floor(+t.value || 1)));
      }
    });

  }

  save(cartName)
  {
    localStorage.setItem(cartName, JSON.stringify(this.systemSettings.cart)); 
  }

  reset(cartName)
  { 
    localStorage.removeItem(cartName); 
  }

  calc()
  {
    const subtotal = this.systemSettings.cart.reduce((s,i)=> s + i.price * i.qty, 0);
    const discount = this.systemSettings.coupon === 'SAVE10' ? Math.round(subtotal * 0.10) : 0;
    const shipping = subtotal > 3000 ? 0 : (subtotal === 0 ? 0 : 250);
    const total = subtotal - discount + shipping;
    return {subtotal,discount,shipping,total};
  }

  render()
  {
    const wrap = this.id('cart');
          wrap.innerHTML = '';

    if(this.systemSettings.cart.length === 0){
      wrap.innerHTML = `<div class="css-basket-card css-basket-empty"><div style="font-size:34px">🛒</div><strong>{{__('basket.empty')}}</strong><div>{{__('basket.order_add_goods_to_continue')}}</div></div>`;
    } else {
      this.systemSettings.cart.forEach(item => {
        const node = document.createElement('div');
              node.className = 'css-basket-cart-item';
              node.innerHTML = `
              <div class="css-basket-thumb" aria-hidden>${item.img || "{{__('basket.photo')}}"}</div>
              <div class="css-basket-item-info">
                <div class="css-basket-item-title">${item.name}</div>
                <div class="css-basket-item-meta">{{__('basket.article')}}: ${item.sku}</div>
              </div>
              <div class="css-basket-item-actions">
                <div class="css-basket-price">${this.format(item.price)}</div>
                <div style="display:flex;gap:10px;align-items:center;margin-top:6px">
                  <div class="css-basket-quantity">
                    <button data-action="minus" data-id="${item.id}">−</button>
                    <input data-id="${item.id}" type="number" min="1" value="${item.qty}" />
                    <button data-action="plus" data-id="${item.id}">+</button>
                  </div>
                  <button class="css-basket-remove" data-id="${item.id}">{{__('basket.remove')}}</button>
                </div>
              </div>
            `;
        wrap.appendChild(node);
      });
    }

    const {subtotal,discount,shipping,total} = this.calc();
    this.id('subtotal').textContent = this.format(subtotal);
    this.id('discount').textContent = this.format(discount);
    this.id('shipping').textContent = shipping === 0 ? (subtotal === 0 ? '—' : "{{__('basket.free')}}") : this.format(shipping);
    this.id('total').textContent = this.format(total);
  }

  // --- Cart helpers ---
  changeQty(id, delta)
  {
    const it = this.systemSettings.cart.find(i=>i.id===id); if(!it) return;
          it.qty = Math.max(1, it.qty + delta);
    this.save(this.systemSettings.cartName);
    this.render();
  }
  
  setQty(id, qty)
  {
    const it = this.systemSettings.cart.find(i=>i.id===id); 
    if(!it) return; 
    it.qty = qty; 
    this.save(this.systemSettings.cartName); 
    this.render(); 
  }
  
  removeItem(id)
  { 
      this.systemSettings.cart = this.systemSettings.cart.filter(i=>i.id!==id); 
      this.save(this.systemSettings.cartName); 
      this.render(); 
  }

  format(v)
  {
    return v.toLocaleString('ru-RU') + ' ₽';
  }

  id(id){
    return document.getElementById(id);
  }
}
 
new Basket();
</script>
@endpush