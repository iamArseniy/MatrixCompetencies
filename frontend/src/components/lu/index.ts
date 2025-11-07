import { defineAsyncComponent } from 'vue';

export const LUAccordion = defineAsyncComponent(() => import('./accordion/LUAccordion.vue'));
export const LUAccordionContent = defineAsyncComponent(() => import('./accordion/LUAccordionContent.vue'));
export const LUAccordionItem = defineAsyncComponent(() => import('./accordion/LUAccordionItem.vue'));
export const LUAccordionTrigger = defineAsyncComponent(() => import('./accordion/LUAccordionTrigger.vue'));

export const LUButton = defineAsyncComponent(() => import('./LUButton.vue'));
export const LUBadge = defineAsyncComponent(() => import('./LUBadge.vue'));

export const LUCard = defineAsyncComponent(() => import('./card/LUCard.vue'));
export const LUCardContent = defineAsyncComponent(() => import('./card/LUCardContent.vue'));

export const LUCarousel = defineAsyncComponent(() => import('./carousel/LUCarousel.vue'));
export const LUCarouselContent = defineAsyncComponent(() => import('./carousel/LUCarouselContent.vue'));
export const LUCarouselItem = defineAsyncComponent(() => import('./carousel/LUCarouselItem.vue'));
export const LUCarouselPrevious = defineAsyncComponent(() => import('./carousel/LUCarouselPrevious.vue'));
export const LUCarouselNext = defineAsyncComponent(() => import('./carousel/LUCarouselNext.vue'));

export const LUTooltip = defineAsyncComponent(() => import('./tooltip/LUTooltip.vue'));
export const LUTooltipTrigger = defineAsyncComponent(() => import('./tooltip/LUTooltipTrigger.vue'));
export const LUTooltipContent = defineAsyncComponent(() => import('./tooltip/LUTooltipContent.vue'));
export const LUTooltipProvider = defineAsyncComponent(() => import('./tooltip/LUTooltipProvider.vue'));

export const LUBreadcrumb = defineAsyncComponent(() => import('./breadcrumb/LUBreadcrumb.vue'));
export const LUBreadcrumbItem = defineAsyncComponent(() => import('./breadcrumb/LUBreadcrumbItem.vue'));
export const LUBreadcrumbList = defineAsyncComponent(() => import('./breadcrumb/LUBreadcrumbList.vue'));
export const LUBreadcrumbLink = defineAsyncComponent(() => import('./breadcrumb/LUBreadcrumbLink.vue'));
export const LUBreadcrumbPage = defineAsyncComponent(() => import('./breadcrumb/LUBreadcrumbPage.vue'));
export const LUBreadcrumbSeparator = defineAsyncComponent(() => import('./breadcrumb/LUBreadcrumbSeparator.vue'));

export const LUPopover = defineAsyncComponent(() => import('./popover/LUPopover.vue'));
export const LUPopoverTrigger = defineAsyncComponent(() => import('./popover/LUPopoverTrigger.vue'));
export const LUPopoverContent = defineAsyncComponent(() => import('./popover/LUPopoverContent.vue'));

export const LUCommand = defineAsyncComponent(() => import('./command/LUCommand.vue'));
export const LUCommandEmpty = defineAsyncComponent(() => import('./command/LUCommandEmpty.vue'));
export const LUCommandGroup = defineAsyncComponent(() => import('./command/LUCommandGroup.vue'));
export const LUCommandInput = defineAsyncComponent(() => import('./command/LUCommandInput.vue'));
export const LUCommandItem = defineAsyncComponent(() => import('./command/LUCommandItem.vue'));
export const LUCommandList = defineAsyncComponent(() => import('./command/LUCommandList.vue'));

export const LUDialog = defineAsyncComponent(() => import('./dialog/LUDialog.vue'));
export const LUDialogTrigger = defineAsyncComponent(() => import('./dialog/LUDialogTrigger.vue'));
export const LUDialogContent = defineAsyncComponent(() => import('./dialog/LUDialogContent.vue'));
export const LUDialogHeader = defineAsyncComponent(() => import('./dialog/LUDialogHeader.vue'));
export const LUDialogTitle = defineAsyncComponent(() => import('./dialog/LUDialogTitle.vue'));
export const LUDialogFooter = defineAsyncComponent(() => import('./dialog/LUDialogFooter.vue'));

export const LUAlertDialog = defineAsyncComponent(() => import('./alert-dialog/LUAlertDialog.vue'));
export const LUAlertDialogAction = defineAsyncComponent(() => import('./alert-dialog/LUAlertDialogAction.vue'));
export const LUAlertDialogCancel = defineAsyncComponent(() => import('./alert-dialog/LUAlertDialogCancel.vue'));
export const LUAlertDialogContent = defineAsyncComponent(() => import('./alert-dialog/LUAlertDialogContent.vue'));
export const LUAlertDialogFooter = defineAsyncComponent(() => import('./alert-dialog/LUAlertDialogFooter.vue'));
export const LUAlertDialogHeader = defineAsyncComponent(() => import('./alert-dialog/LUAlertDialogHeader.vue'));
export const LUAlertDialogTitle = defineAsyncComponent(() => import('./alert-dialog/LUAlertDialogTitle.vue'));

export const LUSidebarProvider = defineAsyncComponent(() => import('./sidebar/LUSidebarProvider.vue'));
export const LUSidebar = defineAsyncComponent(() => import('./sidebar/LUSidebar.vue'));
export const LUSidebarTrigger = defineAsyncComponent(() => import('./sidebar/LUSidebarTrigger.vue'));
export const LUSidebarContent = defineAsyncComponent(() => import('./sidebar/LUSidebarContent.vue'));
export const LUSidebarGroup = defineAsyncComponent(() => import('./sidebar/LUSidebarGroup.vue'));
export const LUSidebarGroupContent = defineAsyncComponent(() => import('./sidebar/LUSidebarGroupContent.vue'));
export const LUSidebarGroupLabel = defineAsyncComponent(() => import('./sidebar/LUSidebarGroupLabel.vue'));
export const LUSidebarMenu = defineAsyncComponent(() => import('./sidebar/LUSidebarMenu.vue'));
export const LUSidebarMenuItem = defineAsyncComponent(() => import('./sidebar/LUSidebarMenuItem.vue'));
export const LUSidebarMenuButton = defineAsyncComponent(() => import('./sidebar/LUSidebarMenuButton.vue'));
export const LUSidebarInput = defineAsyncComponent(() => import('./sidebar/LUSidebarInput.vue'));
export const LUSidebarFooter = defineAsyncComponent(() => import('./sidebar/LUSidebarFooter.vue'));
export const LUSidebarMenuSub = defineAsyncComponent(() => import('./sidebar/LUSidebarMenuSub.vue'));
export const LUSidebarMenuSubItem = defineAsyncComponent(() => import('./sidebar/LUSidebarMenuSubItem.vue'));
export { useSidebar } from './sidebar/utils';

export const LUSelect = defineAsyncComponent(() => import('./select/LUSelect.vue'));
export const LUSelectContent = defineAsyncComponent(() => import('./select/LUSelectContent.vue'));
export const LUSelectGroup = defineAsyncComponent(() => import('./select/LUSelectGroup.vue'));
export const LUSelectItem = defineAsyncComponent(() => import('./select/LUSelectItem.vue'));
export const LUSelectTrigger = defineAsyncComponent(() => import('./select/LUSelectTrigger.vue'));
export const LUSelectValue = defineAsyncComponent(() => import('./select/LUSelectValue.vue'));

export const LUInput = defineAsyncComponent(() => import('./LUInput.vue'));
export const LULabel = defineAsyncComponent(() => import('./LULabel.vue'));
export const LUTextarea = defineAsyncComponent(() => import('./LUTextarea.vue'));
export const LUCheckbox = defineAsyncComponent(() => import('./LUCheckbox.vue'));
export const LURadioGroup = defineAsyncComponent(() => import('./radio/LURadioGroup.vue'));
export const LURadioGroupItem = defineAsyncComponent(() => import('./radio/LURadioGroupItem.vue'));

export const LUTable = defineAsyncComponent(() => import('./table/LUTable.vue'));
export const LUTableHeader = defineAsyncComponent(() => import('./table/LUTableHeader.vue'));
export const LUTableBody = defineAsyncComponent(() => import('./table/LUTableBody.vue'));
export const LUTableRow = defineAsyncComponent(() => import('./table/LUTableRow.vue'));
export const LUTableHead = defineAsyncComponent(() => import('./table/LUTableHead.vue'));
export const LUTableCell = defineAsyncComponent(() => import('./table/LUTableCell.vue'));

export const LUSlider = defineAsyncComponent(() => import('./LUSlider.vue'));
export const LUSkeleton = defineAsyncComponent(() => import('./LUSkeleton.vue'));

export const LUTabs = defineAsyncComponent(() => import('./tabs/LUTabs.vue'));
export const LUTabsContent = defineAsyncComponent(() => import('./tabs/LUTabsContent.vue'));
export const LUTabsList = defineAsyncComponent(() => import('./tabs/LUTabsList.vue'));
export const LUTabsTrigger = defineAsyncComponent(() => import('./tabs/LUTabsTrigger.vue'));

export const LUFormItem = defineAsyncComponent(() => import('./form/LUFormItem.vue'));
export const LUFormLabel = defineAsyncComponent(() => import('./form/LUFormLabel.vue'));
export const LUFormControl = defineAsyncComponent(() => import('./form/LUFormControl.vue'));
export const LUFormMessage = defineAsyncComponent(() => import('./form/LUFormMessage.vue'));

export { Form, Field as LUFormField, FieldArray as LUFormFieldArray } from 'vee-validate';

export const LUCollapsible = defineAsyncComponent(() => import('./collapsible/LUCollapsible.vue'));
export const LUCollapsibleTrigger = defineAsyncComponent(() => import('./collapsible/LUCollapsibleTrigger.vue'));
export const LUCollapsibleContent = defineAsyncComponent(() => import('./collapsible/LUCollapsibleContent.vue'));

export const LUDropdownMenu = defineAsyncComponent(() => import('./dropdown/LUDropdownMenu.vue'));
export const LUDropdownMenuTrigger = defineAsyncComponent(() => import('./dropdown/LUDropdownMenuTrigger.vue'));
export const LUDropdownMenuContent = defineAsyncComponent(() => import('./dropdown/LUDropdownMenuContent.vue'));
export const LUDropdownMenuItem = defineAsyncComponent(() => import('./dropdown/LUDropdownMenuItem.vue'));

export const LUAvatar = defineAsyncComponent(() => import('./avatar/LUAvatar.vue'));
export const LUAvatarFallback = defineAsyncComponent(() => import('./avatar/LUAvatarFallback.vue'));
export const LUAvatarImage = defineAsyncComponent(() => import('./avatar/LUAvatarImage.vue'));

export const LUNumberField = defineAsyncComponent(() => import('./number-field/LUNumberField.vue'));
export const LUNumberFieldContent = defineAsyncComponent(() => import('./number-field/LUNumberFieldContent.vue'));
export const LUNumberFieldDecrement = defineAsyncComponent(() => import('./number-field/LUNumberFieldDecrement.vue'));
export const LUNumberFieldIncrement = defineAsyncComponent(() => import('./number-field/LUNumberFieldIncrement.vue'));
export const LUNumberFieldInput = defineAsyncComponent(() => import('./number-field/LUNumberFieldInput.vue'));

export const LUCombobox = defineAsyncComponent(() => import('./combobox/LUCombobox.vue'));
export const LUComboboxAnchor = defineAsyncComponent(() => import('./combobox/LUComboboxAnchor.vue'));
export const LUComboboxEmpty = defineAsyncComponent(() => import('./combobox/LUComboboxEmpty.vue'));
export const LUComboboxGroup = defineAsyncComponent(() => import('./combobox/LUComboboxGroup.vue'));
export const LUComboboxInput = defineAsyncComponent(() => import('./combobox/LUComboboxInput.vue'));
export const LUComboboxItem = defineAsyncComponent(() => import('./combobox/LUComboboxItem.vue'));
export const LUComboboxItemIndicator = defineAsyncComponent(() => import('./combobox/LUComboboxItemIndicator.vue'));
export const LUComboboxList = defineAsyncComponent(() => import('./combobox/LUComboboxList.vue'));
export const LUComboboxSeparator = defineAsyncComponent(() => import('./combobox/LUComboboxSeparator.vue'));
export const LUComboboxTrigger = defineAsyncComponent(() => import('./combobox/LUComboboxTrigger.vue'));
export const LUComboboxViewport = defineAsyncComponent(() => import('./combobox/LUComboboxViewport.vue'));

export const LUTagsInput = defineAsyncComponent(() => import('./tags-input/LUTagsInput.vue'));
export const LUTagsInputInput = defineAsyncComponent(() => import('./tags-input/LUTagsInputInput.vue'));
export const LUTagsInputItem = defineAsyncComponent(() => import('./tags-input/LUTagsInputItem.vue'));
export const LUTagsInputItemDelete = defineAsyncComponent(() => import('./tags-input/LUTagsInputItemDelete.vue'));
export const LUTagsInputItemText = defineAsyncComponent(() => import('./tags-input/LUTagsInputItemText.vue'));

export const LUScrollArea = defineAsyncComponent(() => import('./scroll-area/LUScrollArea.vue'));
export const LUScrollBar = defineAsyncComponent(() => import('./scroll-area/LUScrollBar.vue'));
