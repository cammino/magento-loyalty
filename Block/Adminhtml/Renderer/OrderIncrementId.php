<?php
class Cammino_Loyalty_Block_Adminhtml_Renderer_OrderIncrementId extends Mage_Adminhtml_Block_Abstract implements Varien_Data_Form_Element_Renderer_Interface
{
    public function render(Varien_Data_Form_Element_Abstract $element)
    {
        $orderId = $element->getValue();
        $incrementId = $orderId ? Mage::getModel('sales/order')->load($orderId)->getIncrementId() : '';

        $html = '<tr>
                    <td class="label"><label for="order_id">Nº Pedido <span class="required">*</span></label></td>
                    <td class="value">
                        <input id="order_id" name="order_id" value="' . $this->escapeHtml($incrementId) . '" type="text" class=" input-text required-entry">
                    </td>
                </tr>';

        return $html;
    }
}
