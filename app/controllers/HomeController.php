<?php
require_once base_app . 'app/models/EventModel.php';
require_once base_app . 'app/models/BlogModel.php';
require_once base_app . 'app/models/ChatbotModel.php';
require_once base_app . 'app/models/RSVPModel.php';
require_once base_app . 'app/models/ProductModel.php';

class HomeController extends Controller {
    private EventModel $events;
    private BlogModel $blogs;
    private ProductModel $products;

    public function __construct() {
        parent::__construct();
        $this->events = new EventModel();
        $this->blogs  = new BlogModel();
        $this->products = new ProductModel();
    }

    public function index(): void {
        $this->render('layouts/public', [
            'pageTitle'     => 'Home',
            'bodyView'      => 'home/index',
            'featuredEvents'=> $this->events->getAll(3, true),
            'latestBlogs'   => $this->blogs->getAll(3, false),
            'upcomingEvents'=> $this->events->getAll(6),
            'products'      => $this->products->getAll(),
        ]);
    }

    public function about(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'About Us',
            'bodyView'  => 'home/about',
        ]);
    }

    public function offices(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'Our Offices',
            'bodyView'  => 'home/offices',
        ]);
    }

    public function savings(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'Savings Products',
            'bodyView'  => 'home/savings',
            'products'  => $this->products->getAll(),
        ]);
    }

    public function loans(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'Loan Products',
            'bodyView'  => 'home/loans',
            'products'  => $this->products->getAll(),
        ]);
    }

    public function literacy(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'Financial Literacy',
            'bodyView'  => 'home/literacy',
            'products'  => $this->products->getAll(),
        ]);
    }

    public function schoolPay(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'School Pay',
            'bodyView'  => 'home/school_pay',
            'products'  => $this->products->getAll(),
        ]);
    }

    public function mobileBanking(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'Mobile Banking',
            'bodyView'  => 'home/mobile',
            'products'  => $this->products->getAll(),
        ]);
    }

    public function services(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'Our Services',
            'bodyView'  => 'home/services',
            'products'  => $this->products->getAll(),
        ]);
    }

    public function events(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'Events',
            'bodyView'  => 'home/events',
            'events'    => $this->events->getAll(),
        ]);
    }

    public function viewEvent(): void {
        $id    = Security::cleanInt($_GET['id'] ?? 0);
        $event = $this->events->getById($id);
        if (!$event) { $this->redirect('?p=events'); }

        $this->render('layouts/public', [
            'pageTitle' => $event['title'],
            'bodyView'  => 'home/event_view',
            'event'     => $event,
        ]);
    }

    public function blog(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'News & Blog',
            'bodyView'  => 'home/blog_list',
            'blogs'     => $this->blogs->getAll(),
        ]);
    }

    public function viewPost(): void {
        $slug = Security::cleanGet('slug');
        $post = $this->blogs->getBySlug($slug);
        if (!$post) { $this->redirect('?p=blog'); }
        $this->blogs->incrementViews((int)$post['id']);

        $this->render('layouts/public', [
            'pageTitle' => $post['title'],
            'bodyView'  => 'home/blog_post',
            'post'      => $post,
        ]);
    }

    public function contact(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'Contact Us',
            'bodyView'  => 'home/contact',
        ]);
    }

    public function loanCalculator(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'Loan Calculator & Apply',
            'bodyView'  => 'home/apply',
        ]);
    }

    public function shares(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'SACCO Shares',
            'bodyView'  => 'home/shares',
            'products'  => $this->products->getAll(),
        ]);
    }

    public function search(): void {
        $term = Security::cleanGet('q');
        $results = [];
        if (!empty($term)) {
            require_once base_app . 'app/models/BlogModel.php';
            // Use inline search via existing models
            $results['events'] = array_filter($this->events->getAll(), fn($e) =>
                stripos($e['title'], $term) !== false || stripos($e['description'] ?? '', $term) !== false
            );
            $results['blogs'] = array_filter($this->blogs->getAll(), fn($b) =>
                stripos($b['title'], $term) !== false || stripos($b['excerpt'] ?? '', $term) !== false
            );
        }
        $this->render('layouts/public', [
            'pageTitle' => 'Search Results',
            'bodyView'  => 'home/search',
            'term'      => $term,
            'results'   => $results,
        ]);
    }

    public function submitContact(): void {
        if (!$this->isPost()) { $this->json(['status' => 'error']); }
        $this->validateCsrf();

        require_once base_app . 'app/models/AppointmentModel.php';
        $model = new AppointmentModel();

        $result = $model->save([
            'fullname' => Security::cleanPost('fullname'),
            'email'    => Security::cleanEmail($_POST['email'] ?? ''),
            'phone'    => Security::cleanPost('phone'),
            'subject'  => Security::cleanPost('subject'),
            'message'  => Security::cleanPost('message'),
        ]);

        if ($result) {
            $this->json(['status' => 'success', 'msg' => 'Thank you! We will get back to you soon.']);
        } else {
            $this->json(['status' => 'error', 'msg' => 'Submission failed. Please try again.']);
        }
    }

    public function submitRSVP(): void {
        if (!$this->isPost()) { $this->json(['status' => 'error']); }
        $this->validateCsrf();

        $rsvp = new RSVPModel();
        $data = [
            'event_id'  => Security::cleanPost('event_id'),
            'name'      => Security::cleanPost('name'),
            'phone'     => Security::cleanPost('phone'),
            'member_id' => $_SESSION['member_id'] ?? 0
        ];

        if ($rsvp->save($data)) {
            $this->json(['status' => 'success', 'msg' => 'Success! Your spot has been reserved.']);
        } else {
            $this->json(['status' => 'error', 'msg' => 'Failed to reserve spot. Please try again.']);
        }
    }
}
