<?php
/**
 * Custom Admin Router for GreenView
 * This router handles routing to controllers in the Adminhtml subdirectory
 *
 * @category   GreenView
 * @package    GreenView_Viewer
 */
class GreenView_Viewer_Controller_Router_Admin extends Mage_Core_Controller_Varien_Router_Admin
{
    /**
     * Match the request to find the right controller
     *
     * @param Zend_Controller_Request_Http $request
     * @return boolean
     */
    public function match(Zend_Controller_Request_Http $request)
    {
        // Get the path
        $path = trim($request->getPathInfo(), '/');
        
        // Check if this is an admin request
        if (!$this->_beforeModuleMatch()) {
            return false;
        }
        
        // Parse the path
        $parts = explode('/', $path);
        
        // Check if this is a GreenView request
        // Pattern: admin/greenview_viewer_welcome/index
        if (isset($parts[1]) && strpos($parts[1], 'greenview_viewer_') === 0) {
            // Extract controller name from greenview_viewer_welcome
            $controllerName = str_replace('greenview_viewer_', '', $parts[1]);
            
            // Set request parameters
            $request->setModuleName('greenview_viewer')
                    ->setControllerName($controllerName)
                    ->setActionName(isset($parts[2]) ? $parts[2] : 'index');
            
            // Set controller class
            $controllerClassName = 'GreenView_Viewer_Adminhtml_' . ucfirst($controllerName) . 'Controller';
            
            // Check if controller file exists
            $controllerFile = Mage::getModuleDir('controllers', 'GreenView_Viewer') 
                            . DS . 'Adminhtml' 
                            . DS . ucfirst($controllerName) . 'Controller.php';
            
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                
                if (class_exists($controllerClassName)) {
                    // Instantiate controller
                    $controllerInstance = Mage::getControllerInstance(
                        $controllerClassName,
                        $request,
                        $this->getFront()->getResponse()
                    );
                    
                    if (!$controllerInstance) {
                        return false;
                    }
                    
                    // Dispatch
                    $request->setDispatched(true);
                    $controllerInstance->dispatch($request->getActionName());
                    
                    return true;
                }
            }
        }
        
        // Not our request, let parent handle it
        return parent::match($request);
    }
}
