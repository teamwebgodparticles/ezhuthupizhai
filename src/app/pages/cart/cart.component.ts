import { Component, OnInit, OnDestroy } from '@angular/core';
import { CartService } from 'src/app/services/cart.service';
import { CartItem } from 'src/app/models/cart-item.model';
import { Observable, Subscription } from 'rxjs';
import { UserService, User } from '../../services/user.service';
import { Router } from '@angular/router';

@Component({
  selector: 'app-cart-page',
  templateUrl: './cart.component.html',
  styleUrls: ['./cart.component.css']
})
export class CartComponent implements OnInit, OnDestroy {
  cartItems$: Observable<CartItem[]>;
  cartTotal$: Observable<number>;
  
  // Coupon-related properties removed as they are now in CouponComponent
  // visibleCouponsWithEligibility$: Observable<any>;
  // currentlyAppliedCoupon$: Observable<any>;

  public totalCouponDiscount$: Observable<number>;
  public deliveryCharge$: Observable<number>;
  public subTotalAfterDiscount$: Observable<number>;
  public finalTotal$: Observable<number>;

  public cartService: CartService;

  public showAlert: boolean = false;
  public alertMessage: string = '';
  public alertType: 'success' | 'danger' | 'info' | 'warning' = 'danger';

  private subscriptions: Subscription = new Subscription();

  public currentUser: User | null = null;

  constructor(
    cartService: CartService,
    private userService: UserService,
    private router: Router
  ) {
    this.cartService = cartService;

    this.cartItems$ = this.cartService.cartItems$;
    this.cartTotal$ = this.cartService.cartTotal$;

    this.totalCouponDiscount$ = this.cartService.totalCouponDiscount$;
    this.deliveryCharge$ = this.cartService.deliveryCharge$;
    this.subTotalAfterDiscount$ = this.cartService.subTotalAfterDiscount$;
    this.finalTotal$ = this.cartService.finalTotal$;
  }

  ngOnInit(): void {
    this.resetAlert();
    this.subscriptions.add(
      this.userService.currentUser$.subscribe((user: User | null) => {
        this.currentUser = user;
        this.cartService.updateCurrentCustomerId(user ? user.id : null);
      })
    );
  }

  ngOnDestroy(): void {
    this.subscriptions.unsubscribe();
  }

  public parseFloat(value: string | number | null | undefined): number {
    return Number.parseFloat(String(value ?? 0));
  }

  onRemoveItem(productId: number): void {
    this.cartService.removeFromCart(productId);
    this.setAlert('Item removed from cart.', 'info');
  }

  onUpdateQuantity(productId: number, event: Event): void {
    const inputElement = event.target as HTMLInputElement;
    const newQuantity = Number(inputElement.value);
    if (!isNaN(newQuantity) && newQuantity >= 0) {
      this.cartService.updateQuantity(productId, newQuantity);
      this.setAlert('Cart quantity updated.', 'info');
    } else {
      this.setAlert('Invalid quantity entered. Quantity must be a number greater than or equal to 0.', 'danger');
    }
  }

  incrementQuantity(productId: number, currentQuantity: number): void {
    this.cartService.updateQuantity(productId, currentQuantity + 1);
    this.setAlert('Quantity increased.', 'info');
  }

  decrementQuantity(productId: number, currentQuantity: number): void {
    if (currentQuantity > 1) {
      this.cartService.updateQuantity(productId, currentQuantity - 1);
      this.setAlert('Item quantity decreased.', 'info');
    } else {
      this.cartService.removeFromCart(productId);
      this.setAlert('Item removed from cart.', 'info');
    }
  }

  // Coupon-related methods removed: onApplyOrRemoveCoupon, onCopyCouponCode, applyManualCoupon

  setAlert(message: string, type: 'success' | 'danger' | 'info' | 'warning'): void {
    this.alertMessage = message;
    this.alertType = type;
    this.showAlert = true;

    setTimeout(() => {
      this.resetAlert();
    }, 5000);
  }

  resetAlert(): void {
    this.showAlert = false;
    this.alertMessage = '';
    this.alertType = 'danger';
  }
}