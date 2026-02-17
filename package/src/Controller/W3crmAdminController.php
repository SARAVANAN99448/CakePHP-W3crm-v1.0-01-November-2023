<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Routing\Router;

/**
 * W3crmAdmin Controller
 *
 */
class W3crmAdminController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */

    public function initialize(): void
     {
         parent::initialize();
         $this->viewBuilder()->setLayout('dashboard');
         $baseUrl = Router::url('/', true);
         $this->set('baseUrl', $baseUrl);
     }
     public function index()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function index2()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
 
     public function employee()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     
     public function coreHr()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
 
     public function finance()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
 
     public function task()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
 
     public function taskSummary()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function performance()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function project()
     {
         $this->set("page_title","");
         $this->set("description","");
     }

    public function addBlog()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
    public function addEmail()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
    public function addRole()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
 
     public function appCalender()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function appProfile1()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function appProfile2()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function autoWrite()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function blog()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function blog1()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function blogCategory()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function chartChartist()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function chartChartjs()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function chartFlot()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function chartMorris()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function chartPeity()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function chartSparkline()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
    
     public function chat()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function chatbot()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function contacts()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function content()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function contentAdd()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function customer()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function customerProfile()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ecomCheckout()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ecomCustomers()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ecomInvoice()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ecomProductDetail()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ecomProductGrid()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ecomProductList()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ecomProductOrder()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function editProfile()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function emailCompose()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function emailInbox()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function emailRead()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function emailTemplate()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function emptyPage()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function fineTuneModels()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function formCkeditor()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function formElement()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function formPickers()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function formValidation()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function formWizard()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function import()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function manageClient()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function mapJqvmap()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function menu()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function pageError400()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->viewBuilder()->setLayout('fullwidth');
     }
     public function pageError403()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->viewBuilder()->setLayout('fullwidth');
     }
     public function pageError404()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->viewBuilder()->setLayout('fullwidth');
     }
     public function pageError500()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->viewBuilder()->setLayout('fullwidth');
     }
     public function pageError503()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->viewBuilder()->setLayout('fullwidth');
     }
     public function pageForgotPassword()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->viewBuilder()->setLayout('login');
     }
     public function pageLockScreen()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->viewBuilder()->setLayout('login');
     }
     public function pageLogin()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->viewBuilder()->setLayout('login');
     }
     public function pageRegister()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->viewBuilder()->setLayout('login');
     }
     public function postDetails()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function prompt()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function reports()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function repurpose()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function rss()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function scheduled()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function setting()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function svgIcon()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function tableBootstrapBasic()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function tableDatatableBasic()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
    
     public function ucLightgallery()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ucNestable()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ucNouiSlider()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ucSelect2()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ucSweetalert()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function ucToastr()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function uiAccordion()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function uiAlert()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function uiBadge()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->set('bodyClass', 'badge-demo');
     }
     public function uiButton()
     {
         $this->set("page_title","");
         $this->set("description","");
         $this->set('bodyClass', 'btn-page');
     }
 
     public function uiButtonGroup()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
 
     public function uiCard()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function uiCarousel()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function uiDropdown()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function uiGrid()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function uiListGroup()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
    
     public function uiModal()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function uiPagination()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function uiPopover()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function uiProgressbar()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
 
     public function uiTab()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
 
     public function uiTypography()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function user()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function userRoles()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
     public function widgetBasic()
     {
         $this->set("page_title","");
         $this->set("description","");
     }
 


    /**
     * View method
     *
     * @param string|null $id W3crm Admin id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $w3crmAdmin = $this->W3crmAdmin->get($id, contain: []);
        $this->set(compact('w3crmAdmin'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $w3crmAdmin = $this->W3crmAdmin->newEmptyEntity();
        if ($this->request->is('post')) {
            $w3crmAdmin = $this->W3crmAdmin->patchEntity($w3crmAdmin, $this->request->getData());
            if ($this->W3crmAdmin->save($w3crmAdmin)) {
                $this->Flash->success(__('The w3crm admin has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The w3crm admin could not be saved. Please, try again.'));
        }
        $this->set(compact('w3crmAdmin'));
    }

    /**
     * Edit method
     *
     * @param string|null $id W3crm Admin id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $w3crmAdmin = $this->W3crmAdmin->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $w3crmAdmin = $this->W3crmAdmin->patchEntity($w3crmAdmin, $this->request->getData());
            if ($this->W3crmAdmin->save($w3crmAdmin)) {
                $this->Flash->success(__('The w3crm admin has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The w3crm admin could not be saved. Please, try again.'));
        }
        $this->set(compact('w3crmAdmin'));
    }

    /**
     * Delete method
     *
     * @param string|null $id W3crm Admin id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $w3crmAdmin = $this->W3crmAdmin->get($id);
        if ($this->W3crmAdmin->delete($w3crmAdmin)) {
            $this->Flash->success(__('The w3crm admin has been deleted.'));
        } else {
            $this->Flash->error(__('The w3crm admin could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
