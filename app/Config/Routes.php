<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('about-us', 'About::index');
$routes->get('heritage', 'Heritage::index');
$routes->get('centres', 'Centres::index');
$routes->get('associations-accreditations', 'Associations::index');
$routes->get('team-member', 'Team::index');
$routes->get('park-street', 'Park::index');
$routes->get('professional-business-accountant-course', 'Professional_business_accountant_course::index');
$routes->get('executive-business-accountant-course', 'executive_business_accountant_course::index');
$routes->get('tally-erp-course', 'tally_erp_course::index');
$routes->get('gst-goods-and-services-tax-course', 'gst_goods_and_services_tax_course::index');
$routes->get('microsoft-office-course', 'microsoft_office_course::index');
$routes->get('placement', 'Placement::index');
$routes->get('sealdah', 'Sealdah::index');
$routes->get('rishra', 'Rishra::index');
$routes->get('malda', 'Malda::index');
$routes->get('kasba', 'kasba::index');
$routes->get('blog', 'Blog::index');
$routes->get('blog/(:segment)', 'Blog::details/$1');
$routes->get('contact-us', 'Contact::index');
$routes->get('/lead-form', 'LeadController::index');
$routes->post('/submit-lead', 'LeadController::submitForm');
$routes->get('/admin/leads', 'LeadController::showLeads');
$routes->get('/thank-you', 'ThankYou::index');
$routes->get('backend/cpadmin/login', 'Cpadmin::login');
$routes->get('backend/cpadmin', 'Cpadmin::index');
$routes->get('/submit-counselling', 'FormController::submitCounselling');
$routes->get('/submit-counsellings', 'FormsController::submitCounsellings');
$routes->get('get-courses', 'CourseController::getCoursesJson');
$routes->get('get-location', 'LocationController::getLocationByPincode');
// $routes->get('/popupform', 'CourseController::popupForm');
// $routes->post('/submit-counselling', 'FormController::submitCounselling');

