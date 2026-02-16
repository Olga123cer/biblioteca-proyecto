import { ComponentFixture, TestBed } from '@angular/core/testing';

import { Footerng } from './footerng';

describe('Footerng', () => {
  let component: Footerng;
  let fixture: ComponentFixture<Footerng>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [Footerng]
    })
    .compileComponents();

    fixture = TestBed.createComponent(Footerng);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
