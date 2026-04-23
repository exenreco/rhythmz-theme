/**
 * Register Application Block
 * @since version 1.0.0
 */
function ApplicationBlock(blocks, editor, element, components, i18n, primitives) {
  const // WP imports
  { SVG, Path } = primitives,
  { createElement } = element,
  { registerBlockType } = blocks,
  { TabPanel, Icon, PanelBody, TextControl, TextareaControl, ToggleControl } = components,
  { InspectorControls } = editor;

  /**
   * Reusable TabPanel for Block Settings
   *
   * @param {ReactNode} settingsControls - Controls for the 'Settings' tab (param 2)
   * @param {ReactNode} styleControls    - Controls for the 'Styles' tab (param 1)
   */
  const DualTabPanel = ({ settingsControls, styleControls }) => {
    // This is the exact SVG path for the "Styles" (half-filled circle) icon
    const styleIcon = createElement(
      SVG,
      { width: 24, height: 24, viewBox: "0 0 24 24" },
      createElement(Path, {
        'fill-rule': "evenodd",
        'clip-rule': "evenodd",
        d: "M20 12a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-1.5 0a6.5 6.5 0 0 1-6.5 6.5v-13a6.5 6.5 0 0 1 6.5 6.5Z",
      }),
    );

    const tabs = [
      settingsControls && {
        name: "settings",
        title: createElement("span", { className: "tab-title" }, [
          createElement(Icon, { icon: "admin-generic", key: "icon" }), // Fixed icon: cog
          createElement(
            "span",
            { className: "screen-reader-text", key: "text" },
            "Settings",
          ),
        ]),
        className: "tab-settings",
      },
      styleControls && {
        name: "styles",
        title: createElement("span", { className: "tab-title" }, [
          createElement(Icon, { icon: styleIcon, key: "icon" }), // Fixed icon: style
          createElement(
            "span",
            { className: "screen-reader-text", key: "text" },
            "Styles",
          ),
        ]),
        className: "tab-styles",
      },
    ].filter(Boolean);

    if (tabs.length === 0) return null;

    return createElement(
      TabPanel,
      {
        className: "icons-block-tabs",
        activeClass: "is-active",
        tabs: tabs,
      },
      (tab) => {
        // Just return the controls directly since they are passed as elements/arrays
        if (tab.name === "settings") return settingsControls;
        if (tab.name === "styles") return styleControls;
        return null;
      },
    );
  };

  /**
   * Block Edit Function
   * @since version 1.0.0
   */
  function edit(props) {
    const { setAttributes, attributes } = props;

    let displayLabels =
      attributes?.fields?.labels &&
      typeof attributes.fields.labels === "boolean"
        ? attributes.fields.labels
        : true;

    const createLabel = (label, required) => {
      return createElement(
        "label",
        { className: "form-label", hidden: !displayLabels },
        [
          createElement("span", { className: "required" }, required ? "*" : ""),
          createElement("span", { className: "label_text" }, label),
        ],
      );
    };

    return [
      createElement(
        InspectorControls,
        { key: "inspector" },
        DualTabPanel({
          // panel settings options
          settingsControls: (() => [
            // EMAIL NAME CONTROLS
            createElement(
              PanelBody,
              { title: "Email Field", initialOpen: false },
              [
                // label
                createElement(TextControl, {
                  label: "Label",
                  value: attributes?.email?.label,
                  onChange: (val) =>
                    setAttributes({
                      email: {
                        ...attributes.email,
                        label: val,
                      },
                    }),
                }),
                // placeholder
                createElement(TextControl, {
                  label: "Placeholder",
                  value: attributes?.email?.placeholder,
                  onChange: (val) =>
                    setAttributes({
                      email: {
                        ...attributes.email,
                        placeholder: val,
                      },
                    }),
                }),
              ],
            ),

            // PHONE NAME CONTROLS
            createElement(
              PanelBody,
              { title: "Phone Field", initialOpen: false },
              [
                //state
                createElement(ToggleControl, {
                  label: "Enabled",
                  checked: attributes?.phone?.enabled,
                  onChange: (val) =>
                    setAttributes({
                      phone: {
                        ...attributes.phone,
                        enabled: val,
                      },
                    }),
                }),
                ...(attributes?.phone?.enabled
                  ? [
                      // required
                      createElement(ToggleControl, {
                        label: "Required",
                        checked: attributes?.phone?.required,
                        onChange: (val) =>
                          setAttributes({
                            phone: {
                              ...attributes.phone,
                              required: val,
                            },
                          }),
                      }),
                      // label
                      createElement(TextControl, {
                        label: "Label",
                        value: attributes?.phone?.label,
                        onChange: (val) =>
                          setAttributes({
                            phone: {
                              ...attributes.phone,
                              label: val,
                            },
                          }),
                      }),
                      // placeholder
                      createElement(TextControl, {
                        label: "Placeholder",
                        value: attributes?.phone?.placeholder,
                        onChange: (val) =>
                          setAttributes({
                            phone: {
                              ...attributes.phone,
                              placeholder: val,
                            },
                          }),
                      }),
                    ]
                  : []),
              ],
            ),

            // FIRST NAME CONTROLS
            createElement(
              PanelBody,
              { title: "First Name Field", initialOpen: false },
              [
                //state
                createElement(ToggleControl, {
                  label: "Enabled",
                  checked: attributes?.firstName?.enabled,
                  onChange: (val) =>
                    setAttributes({
                      firstName: {
                        ...attributes.firstName,
                        enabled: val,
                      },
                    }),
                }),
                ...(attributes?.firstName?.enabled
                  ? [
                      // required
                      createElement(ToggleControl, {
                        label: "Required",
                        checked: attributes?.firstName?.required,
                        onChange: (val) =>
                          setAttributes({
                            firstName: {
                              ...attributes.firstName,
                              required: val,
                            },
                          }),
                      }),
                      // label
                      createElement(TextControl, {
                        label: "Label",
                        value: attributes?.firstName?.label,
                        onChange: (val) =>
                          setAttributes({
                            firstName: {
                              ...attributes.firstName,
                              label: val,
                            },
                          }),
                      }),
                      // placeholder
                      createElement(TextControl, {
                        label: "Placeholder",
                        value: attributes?.firstName?.placeholder,
                        onChange: (val) =>
                          setAttributes({
                            firstName: {
                              ...attributes.firstName,
                              placeholder: val,
                            },
                          }),
                      }),
                    ]
                  : []),
              ],
            ),

            // LAST NAME CONTROLS
            createElement(
              PanelBody,
              { title: "Last Name Field", initialOpen: false },
              [
                //state
                createElement(ToggleControl, {
                  label: "Enabled",
                  checked: attributes?.lastName?.enabled,
                  onChange: (val) =>
                    setAttributes({
                      lastName: {
                        ...attributes.lastName,
                        enabled: val,
                      },
                    }),
                }),
                ...(attributes?.lastName?.enabled
                  ? [
                      // required
                      createElement(ToggleControl, {
                        label: "Required",
                        checked: attributes?.lastName?.required,
                        onChange: (val) =>
                          setAttributes({
                            lastName: {
                              ...attributes.lastName,
                              required: val,
                            },
                          }),
                      }),
                      // label
                      createElement(TextControl, {
                        label: "Label",
                        value: attributes?.lastName?.label,
                        onChange: (val) =>
                          setAttributes({
                            lastName: {
                              ...attributes.lastName,
                              label: val,
                            },
                          }),
                      }),
                      // placeholder
                      createElement(TextControl, {
                        label: "Placeholder",
                        value: attributes?.lastName?.placeholder,
                        onChange: (val) =>
                          setAttributes({
                            lastName: {
                              ...attributes.lastName,
                              placeholder: val,
                            },
                          }),
                      }),
                    ]
                  : []),
              ],
            ),

            // MESSAGE CONTROLS
            createElement(
              PanelBody,
              { title: "Message Field", initialOpen: false },
              [
                //state
                createElement(ToggleControl, {
                  label: "Enabled",
                  checked: attributes?.message?.enabled,
                  onChange: (val) =>
                    setAttributes({
                      message: {
                        ...attributes.message,
                        enabled: val,
                      },
                    }),
                }),
                ...(attributes?.message?.enabled
                  ? [
                      // required
                      createElement(ToggleControl, {
                        label: "Required",
                        checked: attributes?.message?.required,
                        onChange: (val) =>
                          setAttributes({
                            message: {
                              ...attributes.message,
                              required: val,
                            },
                          }),
                      }),
                      // label
                      createElement(TextControl, {
                        label: "Label",
                        value: attributes?.message?.label,
                        onChange: (val) =>
                          setAttributes({
                            message: {
                              ...attributes.message,
                              label: val,
                            },
                          }),
                      }),
                      // placeholder
                      createElement(TextControl, {
                        label: "Placeholder",
                        value: attributes?.message?.placeholder,
                        onChange: (val) =>
                          setAttributes({
                            message: {
                              ...attributes.message,
                              placeholder: val,
                            },
                          }),
                      }),
                    ]
                  : []),
              ],
            ),

            // FILE UPLOAD CONTROLS
            createElement(
              PanelBody,
              { title: "File Upload Field", initialOpen: false },
              [
                //state
                createElement(ToggleControl, {
                  label: "Enabled",
                  checked: attributes?.file?.enabled,
                  onChange: (val) =>
                    setAttributes({
                      file: {
                        ...attributes.file,
                        enabled: val,
                      },
                    }),
                }),
                ...(attributes?.file?.enabled
                  ? [
                      // required
                      createElement(ToggleControl, {
                        label: "Required",
                        checked: attributes?.file?.required,
                        onChange: (val) =>
                          setAttributes({
                            file: {
                              ...attributes.file,
                              required: val,
                            },
                          }),
                      }),
                      // label
                      createElement(TextControl, {
                        label: "Label",
                        value: attributes?.file?.label,
                        onChange: (val) =>
                          setAttributes({
                            file: {
                              ...attributes.file,
                              label: val,
                            },
                          }),
                      }),
                      // placeholder
                      createElement(TextControl, {
                        label: "Placeholder",
                        value: attributes?.file?.placeholder,
                        onChange: (val) =>
                          setAttributes({
                            file: {
                              ...attributes.file,
                              placeholder: val,
                            },
                          }),
                      }),
                    ]
                  : []),
              ],
            ),

            // SUBMIT CONTROLS

            // RESPONSE CONTROLS
          ])(),
          // panel styles options
          styleControls: (() => [createElement("span", {}, "Coming soon")])(),
        }),
      ),

      // BLOCK PREVIEW
      createElement("form", { className: "application-form job-app-custom-form" }, [
        // First & Last Name
        createElement(
          "div",
          {
            className: `${
              attributes?.firstName?.enabled && attributes?.lastName?.enabled
                ? "block-row"
                : "block-column"
            } name-fields`,
          },
          [
            ...(attributes?.firstName?.enabled
              ? [
                  createElement("div", { className: "block-column" }, [
                    createLabel(
                      attributes?.firstName?.label,
                      attributes?.firstName?.required,
                    ),
                    createElement("input", {
                      type: "text",
                      placeholder: attributes.firstName.placeholder,
                      disabled: true,
                    }),
                  ]),
                ]
              : []),
            ...(attributes?.lastName?.enabled
              ? [
                  createElement("div", { className: "block-column" }, [
                    createLabel(
                      attributes?.lastName?.label,
                      attributes?.lastName?.required,
                    ),
                    createElement("input", {
                      type: "text",
                      placeholder: attributes.lastName.placeholder,
                      disabled: true,
                    }),
                  ]),
                ]
              : []),
          ],
        ),

        // Email & Phone
        createElement(
          "div",
          {
            className: `${
              attributes?.phone?.enabled ? "block-row" : "block-column"
            } contact-fields`,
          },
          [
            // email is always required
            createElement("div", { className: "block-column" }, [
              createLabel(
                attributes?.email?.label,
                true,
              ),
              createElement("input", {
                type: "text",
                placeholder: attributes.email.placeholder,
                disabled: true,
              }),
            ]),
            // optional phone
            ...(attributes?.phone?.enabled
              ? [
                  createElement("div", { className: "block-column" }, [
                    createLabel(
                      attributes?.phone?.label,
                      attributes?.phone?.required,
                    ),
                    createElement("input", {
                      type: "text",
                      placeholder: attributes.phone.placeholder,
                      disabled: true,
                    }),
                  ]),
                ]
              : []),
          ],
        ),

        // Message
        ...attributes?.message?.enabled ? [
          createElement("div", { className: "block-column" }, [
            createLabel(
              attributes?.message?.label,
              attributes?.message?.required,
            ),
            createElement("textarea", {
              placeholder: attributes.message.placeholder,
              disabled: true,
            }),
          ]),
        ] : [],

        // File upload
        ...attributes?.file?.enabled ? [
          createElement("div", { className: "block-column" }, [
            createLabel(attributes?.file?.label, attributes?.file?.required),
            createElement("input", {
              type: "file",
              className: "file-input",
              disabled: true,
            }),
            createElement("div", { className: "progress-bar" }),
            createElement("div", { className: "progress-status" }),
            createElement("div", { className: "progress-total" }),
          ]),
        ] : [],

        // Submit button
        createElement(
          "div",
          { className: "block-row has-submit" },
          createElement(
            "button",
            { type: "button", disabled: true },
            attributes.submit.text,
          ),
        ),
      ]),
    ];
  }

  /**
   * Block Save Function
   * @since version 1.0.0
   */
  function save() {
    return null;
  }

  registerBlockType("rhythmz/job-application", {
    title: "Job Application Form",
    icon: "businessperson",
    category: "widgets",
    attributes: {
      fields: {
        type: "object",
        default: {
          gap: "10px",
          labels: true,
          colors: {
            color: "#000000",
            backgroundColor: "#ffffff",
            hoverColor: "#ffffff",
            hoverBackground: "#000000",
          },
          border: {
            top: {size: '0.5px', style: 'solid', color: '#000000'},
            left: {size: '0.5px', style: 'solid', color: '#000000'},
            right: {size: '0.5px', style: 'solid', color: '#000000'},
            bottom: {size: '0.5px', style: 'solid', color: '#000000'},
          },
          padding: {top: "2px",left: "2px",right: "2px",bottom: "2px"},
          borderRadius: '5px',
        },
      },
      file: {
        type: "object",
        default: {
          type: "pdf|doc|docx",
          label: "Upload Resume",
          enabled: true,
          required: true,
        },
      },
      email: {
        type: "object",
        default: {
          label: "Email Address",
          placeholder: "Enter your email address",
        },
      },
      phone: {
        type: "object",
        default: {
          label: "Phone Number",
          enabled: true,
          placeholder: "Enter your phone number",
          required: true,
        },
      },
      message: {
        type: "object",
        default: {
          label: "Message",
          enabled: true,
          placeholder: "Enter your message",
          required: true,
        },
      },
      firstName: {
        type: "object",
        default: {
          label: "First Name",
          enabled: true,
          placeholder: "Enter your first name",
          required: true,
        },
      },
      lastName: {
        type: "object",
        default: {
          label: "Last Name",
          enabled: true,
          placeholder: "Enter your last name",
          required: true,
        },
      },
      submit: {
        type: "object",
        default: {
          text: "Submit Application",
          colors: {
            color: "#000000",
            backgroundColor: "#ffffff",
            hoverColor: "#ffffff",
            hoverBackground: "#000000",
          },
        },
      },
    },
    edit: edit,
    save: save,
  });
};
((blocks, editor, element, components, i18n, primitives) => {
  if (!blocks) return;
  if (!editor) return;
  if(!element) return;
  if(!components) return;
  if(!i18n) return;
  if(!primitives) return;
  ApplicationBlock(blocks, editor, element, components, i18n, primitives);
})(
  window.wp.blocks, 
  window.wp.editor, 
  window.wp.element, 
  window.wp.components,
  window.wp.i18n,
  window.wp.primitives
);
