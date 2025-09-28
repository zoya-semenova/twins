export const formMachine = ({ id, submit }) => [
  {
    id,
    context: {
      validators: {},
      validity: {},
      form: {
        text: ''
      }
    },
    initial: 'editing',
    states: {
      editing: {
        on: {
          VALIDATE: {
            actions: ['validateForm']
          },
          SEND_FORM: {
            cond: { type: 'isFormValid' },
            target: 'submitting'
          },
          INPUT: {
            actions: ['handleInput']
          },
          INIT_INPUT: {
            actions: ['initInput']
          }
        }
      },
      submitting: {
        invoke: {
          id: 'submit',
          src: 'submit',
          onDone: {
            target: 'editing',
            actions: ['clearForm']
          },
          enError: {
            target: 'editing',
            actions: ['handleError']
          }
        }
      }
    }
  }, {
    actions: {
      handleInput: (context, { name, value, validity }) => {
        context.form[name] = value
        context.validity[name] = validity
      },
      initInput: (context, { name, value, validity, validate }) => {
        context.form[name] = value
        context.validity[name] = validity
        context.validators[name] = validate
      },
      validateForm: (context) => {
        Object.keys(context.validators).forEach(name => {
          context.validity[name] = {
            value: context.validators[name](context.form[name]),
            show: true
          }
        })
      },
      clearForm: (context) => {
        Object.keys(context.form).forEach(name => {
          context.form[name] = ''
          context.validity[name] = {
            value: true,
            show: false
          }
        })
      },
      handleError: (context) => {}
    },
    services: {
      submit
    },
    guards: {
      isFormValid: (context) => {
        return Object.values(context.validity).filter(valid => valid.show && !valid.value).length === 0
      }
    }
  }
]
