import Form from "./components/ui/Form";
import Card from "./components/ui/Card";
import Counter from "./components/ui/Counter";
import List from "./components/ui/List";

function App() {
  return (
    <div>
      <h1>Hello React</h1>
      <button>Click Me</button>

      <Form />
      <Card name="Brian J" description="BSIT student" />
      <Counter />
      <List />
    </div>
  );
}

export default App;